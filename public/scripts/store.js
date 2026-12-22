const menu = document.querySelector('.menu');
const account = document.querySelector('.account');

function closeMenus() {
    menu?.setAttribute('aria-expanded', 'false');
    document.querySelector('#nav')?.classList.remove('open');
    if (account) account.open = false;
}

menu?.addEventListener('click', () => {
    const open = document.querySelector('#nav').classList.toggle('open');
    menu.setAttribute('aria-expanded', String(open));
});
document.addEventListener('click', (event) => {
    if (!event.target.closest('.account, .menu')) closeMenus();
    if (event.target.closest('[data-dismiss]')) event.target.closest('.toast').remove();
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenus();
});
document.querySelectorAll('[data-open]').forEach((button) => {
    button.addEventListener('click', () => document.getElementById(button.dataset.open).showModal());
});
document.querySelectorAll('dialog').forEach((dialog) => {
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog && !dialog.matches(':hover')) dialog.close();
    });
});
const toast = document.querySelector('.toast');
if (toast)
    setTimeout(() => {
        if (!toast.matches(':hover, :focus-within')) toast.remove();
    }, 5500);

const finder = document.querySelector('#finder');
if (finder) {
    const sizes = JSON.parse(finder.dataset.sizes);
    const parts = Array.from(finder.querySelectorAll('[data-part]'));
    const field = finder.elements.namedItem('size');
    const options = sizes.map((size) => size.split(/[\/R]/));
    // Preserve the exact-size picker if older inventory uses a different format.
    if (sizes.length && sizes.every((size) => /^\d{3}\/\d{2}R\d{2}$/.test(size))) {
        field.parentElement.hidden = true;
        function refresh(start) {
            let matching = options;
            parts.forEach((part, i) => {
                if (i >= start) {
                    const values = [...new Set(matching.map((row) => row[i]))].sort();
                    part.length = 1;
                    values.forEach((value) => part.add(new Option(value, value)));
                    part.value = values.length === 1 && (i === 0 || parts[i - 1].value) ? values[0] : '';
                    part.disabled = i > 0 && !parts[i - 1].value;
                }
                if (part.value) matching = matching.filter((row) => row[i] === part.value);
            });
            field.value = parts[2].value ? parts[0].value + '/' + parts[1].value + 'R' + parts[2].value : '';
        }
        parts.forEach((part, i) => {
            part.parentElement.hidden = false;
            part.addEventListener('change', () => refresh(i + 1));
        });
        const compact = window.matchMedia('(max-width: 640px)');
        const prompts = parts.map((part) => part.options[0].text);
        const updatePrompts = () => {
            parts.forEach((part, i) => {
                part.options[0].text = compact.matches ? 'Select' : prompts[i];
            });
        };
        compact.addEventListener('change', updatePrompts);
        updatePrompts();
        refresh(0);
    }
}

document.querySelectorAll('[data-step]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('input');
        if (button.dataset.step === 'up') input.stepUp();
        else input.stepDown();
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });
});

const payment = document.querySelector('#payment');
if (payment) {
    const gcash = document.querySelector('#gcash');
    const update = () => {
        gcash.hidden = payment.value !== 'GCash';
        gcash.disabled = gcash.hidden;
    };
    payment.addEventListener('change', update);
    update();
}

document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

const checkout = document.querySelector('#checkout-link');
if (checkout) {
    const quantities = Array.from(document.querySelectorAll('.cart-line input[name="quantity"]'));
    const warning = document.querySelector('#cart-warning');
    const reviewChanges = () => {
        const dirty = quantities.some((input) => input.value !== input.defaultValue);
        warning.hidden = !dirty;
        checkout.setAttribute('aria-disabled', String(dirty));
    };
    quantities.forEach((input) => input.addEventListener('input', reviewChanges));
    checkout.addEventListener('click', (event) => {
        const pending = quantities.find((input) => input.value !== input.defaultValue);
        if (pending) {
            event.preventDefault();
            pending.focus();
        }
    });
    window.addEventListener('pageshow', reviewChanges);
}

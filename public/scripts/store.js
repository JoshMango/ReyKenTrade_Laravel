const menu = document.querySelector('.menu');
const account = document.querySelector('.account');

function closeMenus() {
    menu?.setAttribute('aria-expanded', 'false');
    document.querySelector('#nav')?.classList.remove('open');
    if (account) account.open = false;
}

menu?.addEventListener('click', () => {
    if (account) account.open = false;
    const open = document.querySelector('#nav').classList.toggle('open');
    menu.setAttribute('aria-expanded', String(open));
});
account?.addEventListener('toggle', () => {
    if (account.open) {
        menu.setAttribute('aria-expanded', 'false');
        document.querySelector('#nav').classList.remove('open');
    }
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
        if (event.target !== dialog) return;
        const bounds = dialog.getBoundingClientRect();
        if (
            event.clientX < bounds.left ||
            event.clientX > bounds.right ||
            event.clientY < bounds.top ||
            event.clientY > bounds.bottom
        )
            dialog.close();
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
        const compact = window.matchMedia('(max-width: 1020px)');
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
// Use the same photo order for thumbnails, arrows and touch gestures.
const deck = document.querySelector('.hero');
if (deck?.querySelector('.slide-nav')) {
    const scenes = deck.querySelectorAll('.scene');
    const stories = deck.querySelectorAll('.story');
    const tabs = deck.querySelectorAll('.previews button');
    const probe = deck.querySelector('.probe');
    let index = 0;
    function showStory(next) {
        index = (next + tabs.length) % tabs.length;
        tabs.forEach((tab, i) => {
            tab.setAttribute('aria-pressed', String(i === index));
            scenes[i].hidden = stories[i].hidden = i !== index;
        });
        deck.querySelector('.counter b').textContent = String(index + 1).padStart(2, '0');
        deck.querySelector('.counter i').style.transform = 'translateX(' + index * 100 + '%)';
        probe.hidden = index !== 0;
    }
    tabs.forEach((tab, i) => tab.addEventListener('click', () => showStory(i)));
    deck.querySelectorAll('[data-move]').forEach((button) => {
        button.addEventListener('click', () => showStory(index + Number(button.dataset.move)));
    });
    let start;
    deck.addEventListener(
        'touchstart',
        (e) => {
            start = e.touches.length === 1 ? e.touches[0] : null;
        },
        { passive: true },
    );
    deck.addEventListener('touchend', (e) => {
        if (!start) return;
        const dx = start.clientX - e.changedTouches[0].clientX;
        const dy = start.clientY - e.changedTouches[0].clientY;
        if (Math.abs(dx) > Math.max(55, Math.abs(dy) * 1.5)) showStory(index + Math.sign(dx));
        start = null;
    });
    deck.querySelector('.slide-nav').hidden = false;
}
document.querySelectorAll('[data-terrain]').forEach((link) => {
    const update = () => {
        document.querySelector('.terrain-art').className = 'terrain-art ' + link.dataset.terrain;
    };
    link.addEventListener('mouseenter', update);
    link.addEventListener('focus', update);
});
document.querySelector('[data-finder]').addEventListener('click', (event) => {
    if (!finder) return;
    event.preventDefault();
    event.target.closest('dialog').close();
    finder.scrollIntoView({ block: 'center' });
    finder.querySelector('label:not([hidden]) select').focus({ preventScroll: true });
});
const filters = document.querySelector('.filters');
if (filters) {
    const small = window.matchMedia('(max-width: 850px)');
    const collapse = () => {
        filters.open = !small.matches;
    };
    small.addEventListener('change', collapse);
    collapse();
    document
        .querySelector('[name="sort"]')
        .addEventListener('change', (event) => event.target.form.requestSubmit());
    const modes = document.querySelectorAll('[data-view]');
    function changeLayout(mode) {
        document.querySelector('.listings .grid')?.classList.toggle('list', mode === 'list');
        modes.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.view === mode)));
    }
    document.querySelector('.view-switch').hidden = false;
    modes.forEach((button) =>
        button.addEventListener('click', () => {
            changeLayout(button.dataset.view);
            try {
                sessionStorage.setItem('catalogLayout', button.dataset.view);
            } catch {}
        }),
    );
    try {
        changeLayout(sessionStorage.getItem('catalogLayout') || 'grid');
    } catch {}
}
const upload = document.querySelector('[name=productImage]');
if (upload) {
    const photo = document.querySelector('[data-preview]');
    const previous = photo.getAttribute('src');
    let objectUrl;
    upload.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = upload.files[0] ? URL.createObjectURL(upload.files[0]) : null;
        photo.hidden = !(previous || objectUrl);
        if (!photo.hidden) photo.src = objectUrl || previous;
        else photo.removeAttribute('src');
    });
}

// Keep wide manufacturer graphics readable in portrait product tiles.
document.querySelectorAll('.tire .visual img').forEach((photo) => {
    const fit = () => photo.classList.toggle('wide-photo', photo.naturalWidth > photo.naturalHeight * 1.1);
    if (photo.complete) fit();
    else photo.addEventListener('load', fit, { once: true });
});

@props(['name'])
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
@case('user')<circle cx="12" cy="7.5" r="4"/><path d="M4 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2"/>@break
@case('cart')<path d="M2 3h3l3 13h11l3-10H6M10 20a1 1 0 1 1-2 0 1 1 0 1 1 2 0m10 0a1 1 0 1 1-2 0 1 1 0 1 1 2 0"/>@break
@case('heart')<path d="M20.7 5.1A5.5 5.5 0 0 0 13 5l-1 1-1-1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.7-8.2a5.5 5.5 0 0 0 0-7.7Z"/>@break
@case('search')<circle cx="10.5" cy="10.5" r="7.4"/><path d="m16 16 5.4 5.4"/>@break
@case('arrow')<path d="M3 12h18m-7-7 7 7-7 7"/>@break
@case('back')<path d="M21 12H3m7-7-7 7 7 7"/>@break
@case('menu')<path d="M3 6h18M3 12h18M3 18h18"/>@break
@case('close')<path d="m5 5 14 14M5 19 19 5"/>@break
@case('guide')<path d="M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14"/>@break
@case('wheel')<circle cx="12" cy="12" r="10.5"/><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="1.5"/><path d="M12 10.5V5m1.5 6.5 5.1-1.6m-5.6 3.4 3.1 4.2m-5.1-4.2-3.1 4.2m2.6-6L5.4 9.9"/>@break
@case('truck')<path d="M3 17V5h12v12H9m6-9h4l3 5v4h-1m-6 0h2M3 17h2"/><circle cx="7" cy="17" r="2"/><circle cx="19" cy="17" r="2"/>@break
@case('check')<path d="m4 12 5 5L20 6"/>@break
@case('trash')<path d="M3 6h18M9 6V3h6v3m-10 0 1 15h12l1-15m-9 4v7m4-7v7"/>@break
@case('box')<path d="m12 2 10 5-10 5L2 7zM2 7v10l10 5 10-5V7M12 12v10m-5-17.5 10 5"/>@break
@case('ruler')<path d="m2 16 14-14 6 6-14 14zM6 12l2 2m2-6 2 2m2-6 2 2"/>@break
@case('down')<path d="m6 9 6 6 6-6"/>@break
@case('plus')<path d="M5 12h14M12 5v14"/>@break
@case('filter')<path d="M3 7h4m4 0h10M3 17h10m4 0h4"/><circle cx="9" cy="7" r="2"/><circle cx="15" cy="17" r="2"/>@break
@case('diagonal')<path d="M5 19 19 5M5 5h14v14"/>@break
@case('list')<path d="M3 5h3m4 0h11M3 12h3m4 0h11M3 19h3m4 0h11"/>@break
@case('grid')<path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>@break
@case('zoom')<circle cx="10" cy="10" r="7"/><path d="m15 15 6 6M7 10h6m-3-3v6"/>@break
@endswitch
</svg>

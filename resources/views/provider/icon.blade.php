{{-- Line icons. Pass: name. --}}
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
    @case('dashboard') <rect x="3" y="3" width="7" height="10" rx="1.5"/><rect x="14" y="3" width="7" height="6" rx="1.5"/><rect x="3" y="17" width="7" height="4" rx="1.5"/><rect x="14" y="13" width="7" height="8" rx="1.5"/> @break
    @case('pos') <path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/><path d="m8.5 11.5 3 3L20 6"/> @break
    @case('crm') <path d="M3 11 12 4l9 7"/><path d="M5.5 9.5V20h13V9.5"/><path d="M16 6V4h2.5v4"/> @break
    @case('quotes') <rect x="8" y="7" width="12" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h2"/><path d="M11 12h6M11 16h6"/> @break
    @case('orders') <rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/> @break
    @case('production') <path d="M7 9V3h10v6"/><rect x="3" y="9" width="18" height="8" rx="2"/><path d="M7 14h10v7H7z"/> @break
    @case('inventory') <circle cx="12" cy="12" r="9"/><path d="M12 5v7M5 14h14"/><circle cx="12" cy="13.5" r="1.5"/> @break
    @case('accounting') <path d="M20 4c-8 0-13 5-13 11v2c8 0 13-5 13-13Z"/><path d="M4 21 15 9"/> @break
    @case('reports') <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M6 12h3l2-5 3 10 2-5h2"/> @break
    @case('settings') <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/> @break
    @case('chevron') <path d="m6 9 6 6 6-6"/> @break
    @case('logout') <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 16l-4-4 4-4M6 12h9"/> @break
    @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
    @case('download') <path d="M12 4v11M7.5 11l4.5 4.5L16.5 11"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/> @break
    @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18M8 14h2M14 14h2M8 17h2M14 17h2"/> @break
    @case('user') <circle cx="12" cy="7.5" r="3.5"/><path d="M5 20c0-4 3-6 7-6s7 2 7 6Z"/> @break
    @case('user-clock') <circle cx="11" cy="7.5" r="3.5"/><path d="M12 20H4c0-4 3-6 7-6 1 0 1.8.1 2.5.4"/><circle cx="17" cy="17" r="3.5"/><path d="M17 15.8V17l.8.8"/> @break
    @case('basket') <path d="M4 9h16l-1.5 10a2 2 0 0 1-2 1.7h-9A2 2 0 0 1 5.5 19Z"/><path d="M3 9h18M8 9l2-5M16 9l-2-5M9 13h6"/> @break
    @case('bag') <path d="M5 8h14l1 12H4Z"/><path d="M9 10V7a3 3 0 0 1 6 0v3"/><path d="M10 15h4m-1.5-2 2 2-2 2"/> @break
    @case('cart') <path d="M3 4h2l2.5 11h10l2.5-8H6"/><circle cx="9" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/><path d="M10 10h.01M14 10h.01"/> @break
    @case('money') <circle cx="12" cy="12" r="9"/><path d="M15 9.3c-.5-1-1.6-1.5-3-1.5-1.7 0-2.8.8-2.8 2s1 1.7 2.8 2.1c1.9.4 3 1 3 2.3s-1.2 2-3 2c-1.5 0-2.7-.6-3.2-1.7M12 6v1.8M12 16.2V18"/> @break
@endswitch
</svg>

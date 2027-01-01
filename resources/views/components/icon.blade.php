@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge([
    'class' => $class,
    'viewBox' => '0 0 24 24',
    'fill' => 'none',
    'stroke' => 'currentColor',
    'stroke-width' => '1.7',
    'stroke-linecap' => 'round',
    'stroke-linejoin' => 'round',
    'aria-hidden' => 'true',
    'focusable' => 'false',
]) }}>
    @switch($name)
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18" />
            @break
        @case('arrow-right')
            <path d="M4.5 12h15M13.5 6l6 6-6 6" />
            @break
        @case('arrow-up-right')
            <path d="M7 17 17 7M9 7h8v8" />
            @break
        @case('cart')
            <path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 8H6" />
            <circle cx="9.5" cy="20" r="1.2" />
            <circle cx="18" cy="20" r="1.2" />
            @break
        @case('heart')
            <path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 1 0-7.1 7.1L12 21l8.8-8.3a5 5 0 0 0 0-7.1Z" />
            @break
        @case('shield-check')
            <path d="M12 21s7-3.2 7-9V5.5L12 3 5 5.5V12c0 5.8 7 9 7 9Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('sparkles')
            <path d="M12 3.5 13.6 8l4.4 1.6-4.4 1.6L12 15.7l-1.6-4.5L6 9.6 10.4 8 12 3.5Z" />
            <path d="M18.5 15.5l.6 1.6 1.6.6-1.6.6-.6 1.6-.6-1.6-1.6-.6 1.6-.6.6-1.6Z" />
            @break
        @case('users')
            <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20" />
            <circle cx="9.5" cy="7.5" r="3.5" />
            <path d="M21 20v-1.5a4 4 0 0 0-3-3.8" />
            <path d="M15.5 4.2a3.5 3.5 0 0 1 0 6.6" />
            @break
        @case('graduation-cap')
            <path d="m2.5 9.5 9.5-4 9.5 4-9.5 4-9.5-4Z" />
            <path d="M6.5 11.5v4.2c0 1.6 2.5 2.8 5.5 2.8s5.5-1.2 5.5-2.8v-4.2" />
            <path d="M21.5 9.5v5" />
            @break
        @case('store')
            <path d="M3 9.5 5 4h14l2 5.5" />
            <path d="M4 9.5V20h16V9.5" />
            <path d="M9 20v-5.5h6V20" />
            <path d="M3 9.5a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0" />
            @break
        @case('calendar')
            <rect x="3.5" y="5" width="17" height="16" rx="3" />
            <path d="M8 3v4M16 3v4M3.5 10h17" />
            @break
        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7" />
            @break
        @case('phone')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z" />
            @break
        @case('mail')
            <rect x="2.5" y="5" width="19" height="14" rx="3" />
            <path d="m3 7 9 6 9-6" />
            @break
        @case('map-pin')
            <path d="M20.5 10c0 5.8-8.5 11.5-8.5 11.5S3.5 15.8 3.5 10a8.5 8.5 0 0 1 17 0Z" />
            <circle cx="12" cy="10" r="3" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break
        @case('book-open')
            <path d="M12 6.5C10.5 5 8.4 4.5 4 4.5v13c4.4 0 6.5.5 8 2 1.5-1.5 3.6-2 8-2v-13c-4.4 0-6.5.5-8 2Z" />
            <path d="M12 6.5v13" />
            @break
        @case('building')
            <path d="M4 21V6a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v15" />
            <path d="M15 10h4a1 1 0 0 1 1 1v10" />
            <path d="M8 9h3M8 13h3M8 17h3" />
            <path d="M3 21h18" />
            @break
        @case('coffee')
            <path d="M18 8h1a3.5 3.5 0 0 1 0 7h-1" />
            <path d="M3 8h15v6a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Z" />
            <path d="M7 2v2.5M11 2v2.5M15 2v2.5" />
            @break
        @case('droplet')
            <path d="M12 3.2 17 9a6.6 6.6 0 1 1-10 0l5-5.8Z" />
            @break
        @case('wheat')
            <path d="M12 22V9" />
            <path d="M12 13c-3.2 0-5-2-5-5 3.2 0 5 2 5 5Z" />
            <path d="M12 13c3.2 0 5-2 5-5-3.2 0-5 2-5 5Z" />
            <path d="M12 18c-3.2 0-5-2-5-5 3.2 0 5 2 5 5Z" />
            <path d="M12 18c3.2 0 5-2 5-5-3.2 0-5 2-5 5Z" />
            @break
        @case('leaf')
            <path d="M11 20a7 7 0 0 1-7-7c0-5 4-9 9-9h7v7a9 9 0 0 1-9 9Z" />
            <path d="M4 20 12 12" />
            @break
        @case('target')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="12" cy="12" r="1" />
            @break
        @case('palette')
            <path d="M12 21a9 9 0 1 1 9-9c0 2.6-1.8 4-4 4h-1.7a1.8 1.8 0 0 0-1.3 3.1A1.8 1.8 0 0 1 12 21Z" />
            <circle cx="8" cy="10" r="1" />
            <circle cx="12" cy="7.5" r="1" />
            <circle cx="16" cy="10" r="1" />
            @break
        @case('log-out')
            <path d="M9 21H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3h3" />
            <path d="m16 16 5-4-5-4M21 12H9" />
            @break
        @case('layout-dashboard')
            <rect x="3" y="3" width="8" height="8" rx="2" />
            <rect x="13" y="3" width="8" height="5" rx="2" />
            <rect x="13" y="10" width="8" height="11" rx="2" />
            <rect x="3" y="13" width="8" height="8" rx="2" />
            @break
        @case('chevron-right')
            <path d="m9 5 7 7-7 7" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('alert-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7.5v5M12 16.2h.01" />
            @break
        @case('wallet')
            <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H18a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6.5A2.5 2.5 0 0 1 4 17.5v-11Z" />
            <path d="M4 8h16" />
            <path d="M15.5 13.5h2.5" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('banknote')
            <rect x="3" y="6" width="18" height="12" rx="2" />
            <circle cx="12" cy="12" r="2.5" />
            <path d="M7 9.5h.01M17 14.5h.01" />
            @break
        @case('receipt')
            <path d="M6 3h12v18l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5L6 21V3Z" />
            <path d="M9 8h6M9 12h6M9 16h3" />
            @break
        @case('shopping-bag')
            <path d="M6 8h12l1 12H5L6 8Z" />
            <path d="M9 10V6a3 3 0 0 1 6 0v4" />
            @break
        @case('package')
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" />
            <path d="m4 7.5 8 4.5 8-4.5M12 12v9" />
            @break
        @case('pencil')
            <path d="M4 20h4L20 8l-4-4L4 16v4Z" />
            <path d="m13.5 6.5 4 4" />
            @break
        @case('trash')
            <path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13" />
            <path d="M10 11v5M14 11v5" />
            @break
        @case('megaphone')
            <path d="m3 11 15-6v14L3 13v-2Z" />
            <path d="M6 13v4a3 3 0 0 0 6 0v-2.2" />
            @break
        @case('bell')
            <path d="M18 9a6 6 0 1 0-12 0c0 5-2 6-2 6h16s-2-1-2-6Z" />
            <path d="M10.5 20a2 2 0 0 0 3 0" />
            @break
        @case('file-text')
            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" />
            <path d="M14 3v5h5" />
            <path d="M9 13h6M9 17h4" />
            @break
        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('copy')
            <rect x="9" y="9" width="11" height="11" rx="2" />
            <path d="M15 9V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h3" />
            @break
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <path d="M17.5 6.5h.01" />
            @break
        @case('facebook')
            <path d="M14 8.5V7a1.5 1.5 0 0 1 1.5-1.5H17V2.5h-2.5A4.5 4.5 0 0 0 10 7v1.5H7.5V12H10v9.5h4V12h2.7l.8-3.5H14Z" />
            @break
        @case('youtube')
            <rect x="2.5" y="5.5" width="19" height="13" rx="4" />
            <path d="m10.5 9.5 4.5 2.5-4.5 2.5v-5Z" />
            @break
                    @case('chevron-left')
            <path d="m15 5-7 7 7 7" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5M12 8h.01" />
            @break
        @case('hand-heart')
            <path d="M12 13.5s-3.5-2.1-3.5-4.3a2 2 0 0 1 3.5-1.3 2 2 0 0 1 3.5 1.3c0 2.2-3.5 4.3-3.5 4.3Z" />
            <path d="M4 15.5c2 0 3.5 1.5 6 1.5h4a2 2 0 1 1 0 4H8.5C6 21 4 19 4 19" />
            <path d="m15 17 3.5-2a1.7 1.7 0 0 1 2.2 2.4L17.5 21H14" />
            @break
        @case('credit-card')
            <rect x="2.5" y="5" width="19" height="14" rx="2.5" />
            <path d="M2.5 10h19M6.5 14.5h4" />
            @break
        @case('students-cap')
            <path d="m12 2.5 7 3-7 3-7-3 7-3Z" />
            <path d="M7.5 7.5v2.2c0 1.2 2 2.3 4.5 2.3s4.5-1.1 4.5-2.3V7.5" />
            <circle cx="12" cy="14" r="2.2" fill="currentColor" stroke="none" />
            <path d="M7.5 20.5a4.5 4.5 0 0 1 9 0" fill="currentColor" stroke="none" />
            <circle cx="5.2" cy="15.2" r="1.7" fill="currentColor" stroke="none" />
            <path d="M2 20.5a3.2 3.2 0 0 1 5-2.6" fill="currentColor" stroke="none" />
            <circle cx="18.8" cy="15.2" r="1.7" fill="currentColor" stroke="none" />
            <path d="M17 17.9a3.2 3.2 0 0 1 5 2.6" fill="currentColor" stroke="none" />
            @break
            @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
            @break
        @case('tag')
            <path d="M12.6 3H5a2 2 0 0 0-2 2v7.6a2 2 0 0 0 .6 1.4l7.4 7.4a2 2 0 0 0 2.8 0l7.6-7.6a2 2 0 0 0 0-2.8L14 3.6A2 2 0 0 0 12.6 3Z" />
            <circle cx="8" cy="8" r="1.2" fill="currentColor" stroke="none" />
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m8.5 12.5 2.5 2.5 4.5-5" />
            @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>

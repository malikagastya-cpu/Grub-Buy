@props([
    'name' => 'info',
    'size' => 18,
    'class' => '',
    'label' => null,
])

<svg
    xmlns="http://www.w3.org/2000/svg"
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="round"
    stroke-linejoin="round"
    class="gb-icon {{ $class }}"
    @if($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif
>
    @switch($name)
        @case('cart')
            <circle cx="9" cy="20" r="1.5" />
            <circle cx="18" cy="20" r="1.5" />
            <path d="M2.5 4h2.8l2.2 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.5L22 7.5H6.2" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7.5" />
            <path d="m20 20-3.6-3.6" />
            @break
        @case('bell')
            <path d="M6 8.5a6 6 0 1 1 12 0c0 6.5 2.5 8 2.5 8h-17S6 15 6 8.5" />
            <path d="M10.2 20a2 2 0 0 0 3.6 0" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4.5 20a7.5 7.5 0 0 1 15 0" />
            @break
        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="3.5" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a3.5 3.5 0 0 1 0 6.75" />
            @break
        @case('store')
            <path d="M3 9.5 4.8 4h14.4L21 9.5" />
            <path d="M3 9.5a2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 5 0 2.5 2.5 0 0 0 3 0" />
            <path d="M5 12v8h14v-8" />
            <path d="M9.5 20v-5h5v5" />
            @break
        @case('home')
            <path d="m3 10 9-7 9 7v10a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 20Z" />
            <path d="M9 21.5V14h6v7.5" />
            @break
        @case('grid')
            <rect width="7" height="7" x="3" y="3" rx="1.5" />
            <rect width="7" height="7" x="14" y="3" rx="1.5" />
            <rect width="7" height="7" x="14" y="14" rx="1.5" />
            <rect width="7" height="7" x="3" y="14" rx="1.5" />
            @break
        @case('tag')
            <path d="M12.6 2.6a2 2 0 0 0-1.4-.6H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.8 8.8a2 2 0 0 0 2.8 0l7.2-7.2a2 2 0 0 0 0-2.8Z" />
            <circle cx="7.5" cy="7.5" r="1.2" fill="currentColor" />
            @break
        @case('shield-check')
            <path d="M12 2.5 19.5 5.5v6c0 5-3.3 8.8-7.5 10-4.2-1.2-7.5-5-7.5-10v-6Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('bolt')
            <path d="M13 2 4.5 13.5H12L11 22l8.5-11.5H12Z" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3.2 2" />
            @break
        @case('calendar')
            <rect width="18" height="17" x="3" y="4.5" rx="2" />
            <path d="M16 2.5v4M8 2.5v4M3 9.5h18" />
            @break
        @case('box')
            <path d="M12 2.5 20.5 7v10L12 21.5 3.5 17V7Z" />
            <path d="M3.5 7 12 11.5 20.5 7M12 11.5v10" />
            @break
        @case('receipt')
            <path d="M5 3h14v18l-2.5-1.8L14 21l-2-1.8L10 21l-2.5-1.8L5 21Z" />
            <path d="M8.5 8h7M8.5 12h7M8.5 16h4.5" />
            @break
        @case('chart')
            <path d="M4 20V10M10 20V4M16 20v-7M21 20H3" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3.2" />
            <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.2a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.2a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h.1a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.2a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v.1a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.2a1.7 1.7 0 0 0-1.4 1Z" />
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m8.5 12.2 2.3 2.3 4.8-4.8" />
            @break
        @case('x-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m15 9-6 6M9 9l6 6" />
            @break
        @case('alert-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v4.5M12 16h.01" />
            @break
        @case('file-check')
            <path d="M14.5 2.5H7A2.5 2.5 0 0 0 4.5 5v14A2.5 2.5 0 0 0 7 21.5h10a2.5 2.5 0 0 0 2.5-2.5V7.5Z" />
            <path d="M14 2.5V8h5.5M9.2 14.2l2 2 3.8-3.8" />
            @break
        @case('truck')
            <path d="M3 6.5h11v10H3Z" />
            <path d="M14 9.5h3.8L21 13v3.5h-7Z" />
            <circle cx="7.2" cy="17.5" r="2" />
            <circle cx="17.2" cy="17.5" r="2" />
            @break
        @case('wallet')
            <rect width="18" height="14" x="3" y="5.5" rx="2" />
            <path d="M16 12.5h5" />
            <path d="M3 8.5 15.5 4" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('edit')
            <path d="M16.8 3.5a2.1 2.1 0 0 1 3 3L8 18.3 3.5 19.5l1.2-4.5Z" />
            @break
        @case('trash')
            <path d="M4 7h16M9.5 7V4.5h5V7M6.5 7l.8 12.5a1.8 1.8 0 0 0 1.8 1.5h5.8a1.8 1.8 0 0 0 1.8-1.5L17.5 7" />
            @break
        @case('eye')
            <path d="M2.2 12s3.5-6.5 9.8-6.5 9.8 6.5 9.8 6.5-3.5 6.5-9.8 6.5S2.2 12 2.2 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('arrow-right')
            <path d="M5 12h14M13 6l6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M19 12H5M11 18l-6-6 6-6" />
            @break
        @case('logout')
            <path d="M9 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h4" />
            <path d="M16 17l5-5-5-5M21 12H9" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('laptop')
            <rect width="16" height="11" x="4" y="4.5" rx="1.5" />
            <path d="M2 18.5h20" />
            @break
        @case('shirt')
            <path d="M8.5 4 12 6.2 15.5 4l4.5 3.2-2.1 3.6-2.4-1.3V20h-7V9.5l-2.4 1.3L4 7.2Z" />
            @break
        @case('coffee')
            <path d="M17 8h1.5a3.5 3.5 0 0 1 0 7H17" />
            <path d="M4 8h13v6.5A4.5 4.5 0 0 1 12.5 19h-4A4.5 4.5 0 0 1 4 14.5Z" />
            <path d="M7.5 3.5v2M11 3.5v2M14.5 3.5v2" />
            @break
        @case('book')
            <path d="M4.5 4.5A2.5 2.5 0 0 1 7 2h12.5v18H7a2.5 2.5 0 0 0-2.5 2.5Z" />
            <path d="M4.5 19.5A2.5 2.5 0 0 1 7 17h12.5" />
            @break
        @case('lock')
            <rect width="16" height="11" x="4" y="10.5" rx="2" />
            <path d="M8 10.5V7a4 4 0 0 1 8 0v3.5" />
            @break
        @case('slash')
            <circle cx="12" cy="12" r="9" />
            <path d="m5.7 5.7 12.6 12.6" />
            @break
        @case('upload')
            <path d="M12 16V4M7 9l5-5 5 5M4 20h16" />
            @break
        @case('refresh')
            <path d="M20 11A8 8 0 0 0 5.6 6.2L4 8M4 4v4h4" />
            <path d="M4 13a8 8 0 0 0 14.4 4.8L20 16M20 20v-4h-4" />
            @break
        @case('target')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="12" cy="12" r="1.5" fill="currentColor" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5M12 8h.01" />
    @endswitch
</svg>

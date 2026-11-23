@props(['name'])
<svg {{ $attributes->class(['k-icon']) }} viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('package')
            <path d="m3 7 9-5 9 5v10l-9 5-9-5Z" />
            <path d="m3 7 9 5 9-5M12 12v10M7.5 4.5l9 5" />
        @break

        @case('tasks')
            <rect x="5" y="4" width="14" height="17" rx="2" />
            <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3" />
        @break

        @case('cod')
            <rect x="3" y="5" width="18" height="15" rx="2" />
            <path d="M3 9h18M7 15h3M15 15h2" />
        @break

        @case('lock')
            <rect x="5" y="10" width="14" height="11" rx="2" />
            <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
        @break

        @case('logout')
            <path d="M9 4H5v16h4M14 8l4 4-4 4M9 12h9" />
        @break

        @case('pin')
            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.5" />
        @break

        @case('arrow')
            <path d="M5 12h14m-5-5 5 5-5 5" />
        @break

        @case('back')
            <path d="M19 12H5m5-5-5 5 5 5" />
        @break

        @case('phone')
            <path d="m8 3 3 5-3 2c1.5 3 3 4.5 6 6l2-3 5 3c-1 6-6 6-12 0S3 4 8 3Z" />
        @break

        @case('check')
            <path d="m5 12 4 4L19 6" />
        @break
    @endswitch
</svg>

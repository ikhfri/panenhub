@props(['slug'])

<svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
    @switch($slug)
        @case('sayuran')
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 4C11 4 5 8 5 15a5 5 0 0 0 5 5c7 0 10-7 10-16Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 22c4-6 8-10 14-14"/>
            <path stroke-linecap="round" d="M10 14c-1-2-1-4-1-5m4 2c2 0 4 0 5-1"/>
            @break

        @case('buah-buahan')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7c-2-3 0-5 2-5m-2 5C7 4 3 8 3 13c0 5 3 9 7 9 1 0 2-.5 3-.5s2 .5 3 .5c4 0 7-4 7-9 0-5-4-9-9-6"/>
            <path stroke-linecap="round" d="M12 7c2-2 4-3 6-3"/>
            @break

        @case('umbi-umbian')
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 7c3-3 7-3 10 0l5 5-10 10L6 7Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 7 3 3m3 4 1-5m-1 5-5-1"/>
            <path stroke-linecap="round" d="m10 12 2 1m1 3 2 1"/>
            @break

        @case('biji-bijian')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22V3"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10C8 10 6 7 6 5c4 0 6 2 6 5Zm0 5c-4 0-6-3-6-5 4 0 6 2 6 5Zm0-7c4 0 6-3 6-5-4 0-6 2-6 5Zm0 7c4 0 6-3 6-5-4 0-6 2-6 5Z"/>
            @break

        @case('rempah')
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 8c3-3 8-3 11 0 3 3 1 8-3 11-4 3-9 2-11-2-2-3 0-7 3-9Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 8c0-3 2-5 5-5"/>
            <path stroke-linecap="round" d="M5 7c-2-1-3 0-3 2"/>
            @break

        @default
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-4-2-7-6-7-11 0-2 1-4 3-5 2 0 4 1 4 4 0-3 2-4 4-4 2 1 3 3 3 5 0 5-3 9-7 11Z"/>
            <path stroke-linecap="round" d="M12 20c0-5 2-8 5-11"/>
    @endswitch
</svg>

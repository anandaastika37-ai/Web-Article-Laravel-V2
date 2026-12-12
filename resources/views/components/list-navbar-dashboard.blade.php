@props(['href', 'icon', 'active' => false, 'badge' => null])

<li>
    <a href="{{ $href }}"
       @if ($active) aria-current="page" @endif
       {{ $attributes->merge([
           'class' => 'group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors motion-reduce:transition-none focus:outline-none focus-visible:ring-2 focus-visible:ring-white '
               . ($active ? 'bg-white/10 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white'),
       ]) }}>

        {{-- Penanda halaman aktif --}}
        @if ($active)
            <span aria-hidden="true" class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-white"></span>
        @endif

        <i class="fa-solid {{ $icon }} w-5 text-center text-base {{ $active ? 'text-white' : 'text-gray-500 group-hover:text-gray-300' }}"
           aria-hidden="true"></i>

        <span class="flex-1 truncate">{{ $slot }}</span>

        @if ($badge)
            <span class="rounded-full bg-white px-2 py-0.5 text-xs font-semibold leading-none text-gray-900">
                {{ $badge }}
            </span>
        @endif
    </a>
</li>

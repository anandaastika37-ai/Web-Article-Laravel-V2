@props(['href' => '#', 'active' => false, 'icon' => null])

<li class="w-full">
    <a href="{{ $href }}"
       @if ($active) aria-current="page" @endif
       {{ $attributes->class([
           'flex w-full items-center gap-4 rounded-md px-3 py-2.5 font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-white',
           'bg-gray-200 text-gray-700' => $active,
           'text-gray-300 hover:bg-gray-700 hover:text-white' => ! $active,
       ]) }}>
        @if ($icon)
            <i class="fa-solid {{ $icon }} w-6 text-center text-xl" aria-hidden="true"></i>
        @endif
        <span>{{ $slot }}</span>
    </a>
</li>

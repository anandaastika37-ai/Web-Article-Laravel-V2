@props(['href' => '#', 'active' => false])

<li>
    <a href="{{ $href }}"
    @if ($active)
        aria-current="page"
    @endif
        {{ $attributes->class([
            'block rounded-lg px-3 py-2 text-sm font-medium transition-colors md:rounded-full md:px-4',
            'bg-gray-100 text-gray-900' => $active,
            'text-gray-600 hover:bg-gray-100 hover:text-gray-900' => !$active,
        ]) }}>
        {{ $slot }}
    </a>
</li>

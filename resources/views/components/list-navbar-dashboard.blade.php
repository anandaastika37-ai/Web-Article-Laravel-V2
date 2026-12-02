@props(['href' => '#' , 'active' => false , 'icon' => null])
<li class="w-full">
    <a href="{{$href}}"
    @if ($active)
        aria-current="page"
    @endif
    {{ $attributes->class([
        'flex item-canter gap-4 font-semibold w-full p-2 rounded-sm',
        'bg-gray-200 text-gray-700' => $active,
        'text-gray-200' => !$active
    ]) }}
    >
    @if ($icon)
        <i class="fa-solid {{ $icon }} text-xl" aria-hidden="true"></i>
    @endif
    {{ $slot }}
</a>
</li>

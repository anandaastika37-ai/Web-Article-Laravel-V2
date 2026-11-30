@props(['active' => false])
<li class="w-full">
    <a {{ $attributes->merge([
        'class' => 'relative flex items-center justify-between w-full pb-1 font-medium rounded-sm hover:bg-gray-300 hover:text-black font-poppins text-sm '
            . ($active ? 'bg-gray-300 p-3 text-black rounded-sm' : 'p-3 text-white')
    ]) }}>{{ $slot }}</a>
</li>

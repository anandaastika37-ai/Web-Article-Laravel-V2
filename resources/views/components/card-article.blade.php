@props(['article' => null , 'iconSize' => 'text-xl'])


<article {{ $attributes->merge(['class' => 'shrink-0']) }}>
    <div class="relative">
        <span class="absolute m-2 bg-white text-xs text-gray-800 rounded-md font-bold p-1">Teknologi</span>
        <img class="w-full rounded-md" src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt="">
    </div>
    <div class="description p-1 mt-2">
        <h4 class="text-xl font-bold text-gray-800 font-jakarta">{{$article->headline}}</h4>
        <p class="text-sm mt-1 font-dm-sans text-gray-600">{{$article->subheadline}}</p>
    </div>
    <div class="flex items-center justify-between p-1">
        <span class="text-xs font-medium text-gray-500">{{$article->reading_time}} menit</span>
        <div class="">
            <button><i class="fa-regular fa-heart {{ $iconSize }} text-gray-600"></i></button>
            <button><i class="fa-regular fa-bookmark {{ $iconSize }} text-gray-600"></i></button>
        </div>
    </div>
</article>

@props(['article', 'iconSize' => 'text-xl'])

<article {{ $attributes->merge(['class' => 'shrink-0']) }}>
    <div class="relative">
        <span class="absolute left-2 top-2 rounded-md bg-white px-2 py-1 text-xs font-bold text-gray-800 shadow-sm">
            {{ $article->category->name }}
        </span>
        <img class="aspect-[4/3] w-full rounded-md object-cover"
            src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt="{{ $article->headline }}"
            loading="lazy">
    </div>

    <div class="description mt-2 p-1">
        <h4 class="line-clamp-2 font-jakarta text-xl font-bold leading-snug text-gray-800">
            {{ $article->headline }}
        </h4>
        <p class="mt-1 line-clamp-2 h-15 font-dm-sans text-sm text-gray-600">
            {{ $article->subheadline }}
        </p>
    </div>

    <div class="flex items-center justify-between p-1">
        <span class="text-xs font-medium text-gray-500">{{ $article->reading_time }} menit</span>

        <div class="flex items-center gap-3">
            <button type="button" aria-label="Sukai artikel"
                class="text-gray-600 transition-colors hover:text-red-500">
                <i class="fa-regular fa-heart {{ $iconSize }}" aria-hidden="true"></i>
            </button>
            <button type="button" aria-label="Simpan artikel"
                class="text-gray-600 transition-colors hover:text-blue-900">
                <i class="fa-regular fa-comment {{ $iconSize }}" aria-hidden="true"></i>
            </button>
            <button type="button" aria-label="Simpan artikel"
                class="text-gray-600 mr-4 transition-colors hover:text-yellow-900">
                <i class="fa-regular fa-bookmark {{ $iconSize }}" aria-hidden="true"></i>
            </button>
            <button type="button" aria-label="Simpan artikel"
                class="text-gray-600 transition-colors hover:text-teal-900">
                <i class="fa-solid fa-ellipsis {{ $iconSize }}" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</article>

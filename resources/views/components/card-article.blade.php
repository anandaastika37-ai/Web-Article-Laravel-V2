@props(['article', 'iconSize' => 'text-base'])

<article
    {{ $attributes->merge(['class' => 'group flex shrink-0 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white transition-shadow hover:shadow-lg']) }}>
    <a href="{{ route('article.show', $article) }}" class="block">
        <div class="relative overflow-hidden">
            <img class="aspect-[4/3] w-full object-cover transition-transform duration-300 group-hover:scale-105"
                src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt="{{ $article->headline }}" loading="lazy">
            <span
                class="absolute left-3 top-3 rounded-md bg-white px-3 py-1 text-xs font-semibold text-blue-900 shadow-sm">
                {{ $article->category->name }}
            </span>
        </div>

        <div class="px-4 pt-4">
            <h4
                class="line-clamp-2 font-jakarta text-lg font-bold leading-snug text-gray-900 transition-colors group-hover:text-blue-900">
                {{ $article->headline }}
            </h4>
            <p class="mt-2 line-clamp-2 font-dm-sans text-sm leading-relaxed text-gray-600">
                {{ $article->subheadline }}
            </p>
        </div>
    </a>

    <div class="mt-auto px-4 pb-3 pt-4">
        {{-- Data penulis --}}
        <div class="mb-3 ">
            <span
                class="truncate text-sm font-semibold group-hover:text-gray-500 text-gray-400 hover:text-gray-700 flex items-center gap-2 ">
                <i class="fa-solid fa-feather-pointed text-base " aria-hidden="true"></i>
                {{ $article->user->username }}
            </span>
        </div>

        <div class="flex items-center justify-between border-t border-gray-100 pt-2">
            <span class="flex items-center gap-1.5 whitespace-nowrap text-xs font-medium text-gray-500">
                <i class="fa-regular fa-clock" aria-hidden="true"></i>
                {{ $article->reading_time }} menit
            </span>

            <div class="flex items-center">
                @auth
                    <button type="button" aria-label="Sukai artikel"
                        data-toggle-url="{{ route('article.like', $article) }}"
                        class="flex h-8 w-8 items-center justify-center">
                        <i class="{{ $article->liked ? 'fa-solid' : 'fa-regular' }} fa-heart {{ $iconSize }}"></i>
                    </button>
                @else
                    <a href="{{ route('login') }}" aria-label="Login untuk menyukai"
                        class="flex h-8 w-8 items-center justify-center"><i
                            class="fa-regular fa-heart {{ $iconSize }}"></i></a>
                @endauth

                <a href="{{ route('article.show', $article) }}#comments" aria-label="Komentari artikel"
                    class="flex h-8 w-8 items-center justify-center">
                    <i class="fa-regular fa-comment {{ $iconSize }}"></i>
                </a>

                @auth
                    <button type="button" aria-label="Simpan artikel"
                        data-toggle-url="{{ route('article.save', $article) }}"
                        class="flex h-8 w-8 items-center justify-center">
                        <i class="{{ $article->saved ? 'fa-solid' : 'fa-regular' }} fa-bookmark {{ $iconSize }}"></i>
                    </button>
                @endauth
                <button type="button" aria-label="Opsi lainnya"
                    class="flex h-8 w-8 items-center justify-center rounded-full text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900">
                    <i class="fa-solid fa-ellipsis {{ $iconSize }}" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</article>

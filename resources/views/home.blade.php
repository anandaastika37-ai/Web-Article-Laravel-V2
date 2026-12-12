<x-layout>
    <div class="home-container mx-auto w-full max-w-6xl space-y-10 px-4 py-6">

        {{-- Headline utama + 2 berita pendamping --}}
        <section class="grid grid-cols-2 gap-3 lg:grid-cols-3">
            <article class="group relative col-span-2 aspect-[4/3] overflow-hidden rounded-xl lg:row-span-2 lg:aspect-auto">
                <img class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105 motion-reduce:transform-none"
                    src="{{ asset('img/pexels-thepaintedsquare-4199662.jpg') }}" alt="">
                <div class="absolute inset-0 bg-linear-to-t from-gray-950/90 via-gray-950/30 to-transparent"></div>

                <span class="absolute left-3 top-3 rounded-md bg-white px-2.5 py-1 text-xs font-bold text-gray-700">Teknologi</span>
                <div class="absolute right-3 top-3 flex flex-col gap-2">
                    <button type="button" aria-label="Like" class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-900/40 text-white backdrop-blur-sm transition hover:bg-white hover:text-red-500">
                        <i class="fa-regular fa-heart text-sm" aria-hidden="true"></i>
                    </button>
                    <button type="button" aria-label="Save" class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-900/40 text-white backdrop-blur-sm transition hover:bg-white hover:text-gray-900">
                        <i class="fa-regular fa-bookmark text-sm" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6">
                    <h2 class="font-jakarta text-xl font-bold leading-tight text-white sm:text-3xl">Perkembangan Robotika dalam Dunia Industri</h2>
                    <p class="font-dm-sans mt-2 text-sm text-gray-300 sm:text-base">Inovasi kesehatan digital mempermudah masyarakat</p>
                </div>
            </article>

            @for ($i = 0; $i < 2; $i++)
                <article class="group relative aspect-[3/4] overflow-hidden rounded-xl sm:aspect-[4/3]">
                    <img class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105 motion-reduce:transform-none"
                        src="{{ asset('img/pexels-thepaintedsquare-4199662.jpg') }}" alt="">
                    <div class="absolute inset-0 bg-linear-to-t from-gray-950/90 via-gray-950/30 to-transparent"></div>

                    <span class="absolute left-2 top-2 rounded-md bg-white px-2 py-0.5 text-[10px] font-bold text-gray-700">Teknologi</span>
                    <div class="absolute right-2 top-2 flex flex-col gap-1.5">
                        <button type="button" aria-label="Like" class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-900/40 text-white backdrop-blur-sm transition hover:bg-white hover:text-red-500">
                            <i class="fa-regular fa-heart text-xs" aria-hidden="true"></i>
                        </button>
                        <button type="button" aria-label="Save" class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-900/40 text-white backdrop-blur-sm transition hover:bg-white hover:text-gray-900">
                            <i class="fa-regular fa-bookmark text-xs" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 p-3">
                        <h3 class="font-jakarta line-clamp-3 text-sm font-bold leading-snug text-white">Perkembangan Robotika dalam Dunia Industri</h3>
                        <p class="font-dm-sans mt-1 line-clamp-2 text-xs text-gray-300">Inovasi kesehatan digital mempermudah masyarakat</p>
                    </div>
                </article>
            @endfor
        </section>

        {{-- Trending --}}
        <section class="trending">
            <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                <h3 class="text-2xl font-bold text-gray-800">Trending</h3>
                <a href="/explore" class="group flex items-center gap-1 text-sm font-semibold text-blue-600">
                    See More
                    <i class="fa-solid fa-chevron-right text-xs transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 flex snap-x gap-4 overflow-x-auto pb-3">
                {{-- Contoh 4 kartu, nanti ganti dengan data trending --}}
                @for ($i = 1; $i <= 4; $i++)
                    <article class="group w-60 shrink-0 snap-start lg:w-auto lg:flex-1">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-gray-100">
                            <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105 motion-reduce:transform-none"
                                src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt="">
                            <span class="absolute left-2 top-2 rounded-md bg-white px-2 py-0.5 text-[10px] font-bold text-gray-700">Teknologi</span>
                        </div>

                        <div class="mt-3 flex gap-3">
                            <span class="font-jakarta text-4xl font-extrabold leading-none text-gray-300">{{ $i }}</span>
                            <div class="min-w-0">
                                <h4 class="font-jakarta line-clamp-2 text-[15px] font-bold leading-snug text-gray-800">Perkembangan Robotika dalam Dunia Industri</h4>
                                <p class="font-dm-sans mt-1 line-clamp-2 text-[13px] text-gray-500">Inovasi kesehatan digital mempermudah masyarakat</p>
                            </div>
                        </div>

                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-xs font-medium text-gray-500"><i class="fa-regular fa-clock mr-1" aria-hidden="true"></i>2 menit</span>
                            <div class="flex">
                                <button type="button" aria-label="Like" class="h-8 w-8 rounded-md text-gray-500 transition hover:bg-red-50 hover:text-red-500">
                                    <i class="fa-regular fa-heart text-sm" aria-hidden="true"></i>
                                </button>
                                <button type="button" aria-label="Save" class="h-8 w-8 rounded-md text-gray-500 transition hover:bg-blue-50 hover:text-blue-600">
                                    <i class="fa-regular fa-bookmark text-sm" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                @endfor
            </div>
        </section>

        {{-- What's News --}}
        <section class="terbaru">
            <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                <h3 class="text-2xl font-bold text-gray-800">What's News</h3>
                <a href="/explore" class="group flex items-center gap-1 text-sm font-semibold text-blue-600">
                    See More
                    <i class="fa-solid fa-chevron-right text-xs transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                @forelse ($articles as $article)
                    <x-card-article :article="$article"></x-card-article>
                @empty
                    <p class="col-span-full rounded-lg border border-dashed border-gray-300 py-10 text-center text-sm text-gray-500">
                        No articles yet.
                    </p>
                @endforelse
            </div>

        </section>
    </div>
</x-layout>

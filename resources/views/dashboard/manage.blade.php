<x-layout-dashboard>
    <div class="mx-auto max-w-7xl space-y-5 px-4 py-6">

        {{-- Toolbar --}}
        <div class="space-y-3 rounded-lg border border-gray-200 bg-white p-3">
            <div class="flex items-center gap-2">
                <div class="relative min-w-0 flex-1">
                    <input type="text" name="search" id="search" placeholder="Search articles..." aria-label="Search articles"
                        class="h-10 w-full rounded-md border border-gray-300 bg-white pl-9 pr-3 text-sm text-gray-700 placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <button type="submit" aria-label="Search"
                        class="absolute inset-y-0 left-0 flex w-9 items-center justify-center text-gray-400 hover:text-gray-700">
                        <i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i>
                    </button>
                </div>

                <a href="/write"
                    class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-gray-800 px-4 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Write Article
                </a>
            </div>

            <div class="grid grid-cols-3 gap-2 sm:flex">
                <select name="status" aria-label="Status"
                    class="h-10 min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Status</option>
                    <option value="public">Public</option>
                    <option value="draft">Draft</option>
                </select>

                <select name="category" aria-label="Category"
                    class="h-10 min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Categories</option>
                    <option value="technology">Technology</option>
                    <option value="education">Education</option>
                    <option value="business">Business</option>
                    <option value="lifestyle">Lifestyle</option>
                    <option value="sports">Sports</option>
                    <option value="entertainment">Entertainment</option>
                    <option value="politics">Politics</option>
                </select>

                <select name="sort" aria-label="Sort by"
                    class="h-10 min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="latest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="updated">Recently Updated</option>
                    <option value="title_asc">Title (A-Z)</option>
                    <option value="title_desc">Title (Z-A)</option>
                    <option value="most_viewed">Most Viewed</option>
                    <option value="least_viewed">Least Viewed</option>
                </select>
            </div>
        </div>

        {{-- Daftar artikel --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3">
            @forelse ($articles as $article)
                <article class="group flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white transition hover:border-gray-300 hover:shadow-md">
                    <div class="relative aspect-[16/10] overflow-hidden bg-gray-100">
                        <img src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt=""
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105 motion-reduce:transform-none">
                        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium capitalize shadow-sm {{ $article['status'] === 'public' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
                            {{ $article['status'] }}
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col items-start p-4">
                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">
                            {{ $article->category?->name ?? 'Uncategorized' }}
                        </span>
                        <h3 class="mt-3 line-clamp-2 font-semibold leading-snug text-gray-900">{{ $article['headline'] }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-sm leading-6 text-gray-500">{{ Str::words($article['body_content'], 15, '...') }}</p>
                        <div class="mt-auto flex w-full items-center justify-between gap-2 pt-4 text-xs text-gray-400">
                            <span><i class="fa-regular fa-calendar mr-1" aria-hidden="true"></i>{{ $article->updated_at?->format('d M Y') }}</span>
                            <span><i class="fa-regular fa-clock mr-1" aria-hidden="true"></i>{{ $article['reading_time'] }} min</span>
                        </div>
                    </div>

                    {{-- Footer: statistik + aksi --}}
                    <div class="flex items-center justify-between border-t border-gray-100 px-4 py-2">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-heart" aria-hidden="true"></i> 2k</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-comment" aria-hidden="true"></i> 50</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('article.edit', $article) }}" aria-label="Edit article" title="Edit"
                                class="flex h-9 w-9 items-center justify-center rounded-md bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                                <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
                            </a>
                            <button type="button" aria-label="Delete article" title="Delete"
                                class="flex h-9 w-9 items-center justify-center rounded-md bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600">
                                <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-lg border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <i class="fa-regular fa-newspaper text-3xl text-gray-300" aria-hidden="true"></i>
                    <p class="mt-3 font-medium text-gray-800">No articles yet</p>
                    <p class="mt-1 text-sm text-gray-500">Select Write Article to create your first one.</p>
                </div>
            @endforelse
        </div>
        @if ($articles->hasPages())
            <li>{{ $articles->links() }}</li>
        @endif
    </div>
</x-layout-dashboard>

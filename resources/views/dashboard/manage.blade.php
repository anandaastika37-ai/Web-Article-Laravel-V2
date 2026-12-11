<x-layout-dashboard>
    <div class="mt-4">
        <div class="flex flex-wrap items-center justify-between gap-3 px-3">
            <div class="search relative w-full sm:w-64">
                <input type="text" name="search" id="search" placeholder="Search articles..."
                    class="h-10 w-full rounded-md border border-gray-300 bg-white pl-8 pr-3 text-xs text-gray-700 shadow-xs transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                <button type="submit" aria-label="Search"
                    class="absolute inset-y-0 left-0 flex w-8 items-center justify-center text-gray-400 transition hover:text-gray-700">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </button>
            </div>

            <div class="btn flex flex-wrap items-center gap-2">
                <select name="status"
                    class="h-8 rounded-md border border-gray-300 bg-white px-2.5 text-xs text-gray-700 shadow-xs transition focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Status</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                    <option value="pending">Pending</option>
                    <option value="archived">Archived</option>
                </select>

                <select name="category"
                    class="h-8 rounded-md border border-gray-300 bg-white px-2.5 text-xs text-gray-700 shadow-xs transition focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Categories</option>
                    <option value="technology">Technology</option>
                    <option value="education">Education</option>
                    <option value="business">Business</option>
                    <option value="lifestyle">Lifestyle</option>
                    <option value="sports">Sports</option>
                    <option value="entertainment">Entertainment</option>
                    <option value="politics">Politics</option>
                </select>

                <select name="sort"
                    class="h-8 rounded-md border border-gray-300 bg-white px-2.5 text-xs text-gray-700 shadow-xs transition focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="latest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="updated">Recently Updated</option>
                    <option value="title_asc">Title (A-Z)</option>
                    <option value="title_desc">Title (Z-A)</option>
                    <option value="most_viewed">Most Viewed</option>
                    <option value="least_viewed">Least Viewed</option>
                </select>

                <a href="/write"
                    class="inline-flex h-8 items-center gap-1.5 rounded-md bg-gray-800 px-3 text-xs font-medium text-white transition hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
                    <i class="fa-solid fa-plus"></i> Write Article
                </a>
            </div>
        </div>
        <div class="article mt-5 px-2 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($articles as $article)
            <article
                class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white transition hover:border-gray-300 hover:shadow-sm">

                <div class="relative aspect-[4/3] bg-gray-100">
                    <img src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt=""
                        class="h-full w-full object-cover">

                    {{-- Draft: bg-amber-50 text-amber-700 / dot bg-amber-500 --}}
                    {{-- Public: bg-green-50 text-green-700 / dot bg-green-500 --}}
                    <span
                        class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 shadow-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        {{ $article['status'] }}
                    </span>
                </div>

                <div class="flex flex-col p-4">
                    <h3 class=" line-clamp-2 font-semibold leading-snug text-gray-800">{{ $article['headline'] }}</h3>
                    <p class="mt-1 line-clamp-3 text-sm text-gray-500">{{ Str::words($article['body_content'] , 15 , '..') }}</p>
                    <div class="flex items-start flex-col justify-between gap-2 text-xs text-gray-500 mt-3">
                        <span class="rounded bg-blue-200/60 px-2 py-0.5 font-medium text-blue-600">{{ $article->category['name'] }}</span>
                    </div>
                </div>

                {{-- Footer: stats + actions --}}
                <div class="flex items-center justify-between px-4 py-1">
                    <div class="flex items-center gap-3 text-gray-500">
                        <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-heart text-red-400/80"
                                aria-hidden="true"></i> 2k</span>
                        <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-comment text-blue-400/80"
                                aria-hidden="true"></i> 50</span>
                    </div>

                    <div class="flex items-center gap-0.5">
                        <a href="{{ route('article.edit' , $article) }}" aria-label="Edit article"
                            class="flex h-8 w-8 items-center justify-center text-xl rounded-md text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800">
                            <i class="fa-regular fa-pen-to-square " aria-hidden="true"></i>
                        </a>
                        <button type="button" aria-label="Delete article"
                            class="flex h-8 w-8 items-center justify-center text-xl rounded-md text-gray-400 transition hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600">
                            <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</x-layout-dashboard>

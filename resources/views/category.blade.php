<x-layout>
    {{-- Kategori: scroll horizontal, menempel di bawah navbar (h-16) saat halaman di-scroll --}}
    <header class="sticky top-16 z-40 border-b border-gray-200 bg-white/85 backdrop-blur supports-[backdrop-filter]:bg-white/70">

        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Kategori artikel">
            <ul
                class="flex items-center gap-2 overflow-x-auto whitespace-nowrap py-3 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                @foreach ($categories as $category)
                    <li
                        class="shrink-0 rounded-full cursor-pointer border border-gray-200 px-4 py-1.5 text-sm font-medium text-gray-700 transition-colors hover:border-gray-900 hover:text-gray-900">
                        {{ $category->name }}
                    </li>
                @endforeach
            </ul>
        </nav>
    </header>

    {{-- Daftar artikel: 1 kolom di mobile, 2 di tablet, 3 di desktop --}}
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Toolbar (statis) --}}
        <form role="search" onsubmit="return false" class="mb-8 flex flex-col gap-3 rounded-lg border border-gray-200 bg-white p-3">
            <div class="relative">
                <input type="text" name="search" id="search" placeholder="Search articles..." aria-label="Search articles"
                    class="h-10 w-full rounded-md border border-gray-300 bg-white pl-9 pr-3 text-sm text-gray-700 placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                <button type="submit" aria-label="Search"
                    class="absolute inset-y-0 left-0 flex w-9 items-center justify-center text-gray-400 hover:text-gray-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-2 lg:grid-cols-[repeat(4,minmax(0,1fr))_auto]">
                <select name="duration" aria-label="Reading time"
                    class="h-10 w-full min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Durations</option>
                    <option value="short">Short (≤ 3 min)</option>
                    <option value="medium">Medium (4–7 min)</option>
                    <option value="long">Long (&gt; 7 min)</option>
                </select>

                <select name="period" aria-label="Published"
                    class="h-10 w-full min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                </select>

                <select name="likes" aria-label="Likes"
                    class="h-10 w-full min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="">All Likes</option>
                    <option value="10">10+ Likes</option>
                    <option value="50">50+ Likes</option>
                    <option value="100">100+ Likes</option>
                </select>

                <select name="sort" aria-label="Sort by"
                    class="h-10 w-full min-w-0 rounded-md border border-gray-300 bg-white px-2 text-xs sm:px-3 sm:text-sm text-gray-700 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                    <option value="latest">Newest</option>
                    <option value="oldest">Oldest</option>
                    <option value="updated">Recently Updated</option>
                    <option value="title_asc">Title (A-Z)</option>
                    <option value="title_desc">Title (Z-A)</option>
                    <option value="most_viewed">Most Viewed</option>
                    <option value="least_viewed">Least Viewed</option>
                    <option value="most_liked">Most Liked</option>
                    <option value="least_liked">Least Liked</option>
                    <option value="most_commented">Most Commented</option>
                    <option value="shortest">Shortest Read</option>
                    <option value="longest">Longest Read</option>
                </select>

                <button type="reset"
                    class="col-span-2 inline-flex h-10 lg:col-span-1 items-center justify-center whitespace-nowrap rounded-md bg-gray-800 px-4 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
                    Reset
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-2">
            @foreach ($allArticle as $article)
                <x-card-article :article="$article" iconSize="text-[18px]"/>
            @endforeach
        </div>
        @if ($allArticle->hasPages())
            <li class="list-none">{{ $allArticle->links() }}</li>
        @else
             <p class="py-20 text-center text-sm text-gray-500">Belum ada artikel untuk ditampilkan.</p>
        @endif
    </div>
</x-layout>

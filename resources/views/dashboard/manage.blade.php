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
        <div class="article">
            <article>
                <div class="">
                    <h3></h3>
                </div>
            </article>
        </div>
    </div>
</x-layout-dashboard>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordToday</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/app.css' , 'resources/js/app.js'])
</head>
<body>
<div class="mx-auto max-w-3xl space-y-4 px-4 py-6 sm:py-10">

    <!-- Navigasi -->
    <nav class="flex items-center justify-between gap-3">
        <a href="/manage"
           class="inline-flex items-center gap-2 rounded-md px-2 py-2 text-sm font-medium text-gray-600 transition hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Back to articles
        </a>
    </nav>

    <article class="break-words rounded-lg border border-gray-200 bg-white">

        <!-- Header -->
        <header class="border-b border-gray-200 p-5 sm:p-10">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="rounded-md bg-gray-800 px-2.5 py-1 text-xs font-medium text-white">Technology</span>
                <span class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-600">
                    <i class="fa-solid fa-globe" aria-hidden="true"></i>
                    Public
                </span>
            </div>

            <h1 class="text-3xl font-bold leading-tight tracking-tight text-gray-900 sm:text-4xl">
                {{ $article->headline }}
            </h1>
            <p class="mt-3 text-lg leading-relaxed text-gray-500 sm:text-xl">
                {{ $article->body_content }}
            </p>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700" aria-hidden="true">J</span>
                    <div>
                        <p class="text-sm font-medium text-gray-800">John Doe</p>
                        <time datetime="2026-12-12" class="text-xs text-gray-500">{{$article->published_at->format('D M Y')}}</time>
                    </div>
                </div>
                <p class="inline-flex items-center gap-2 text-sm text-gray-500">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    5 min read
                </p>
            </div>
        </header>

        <!-- Isi artikel -->
        <div class="space-y-6 p-5 sm:p-10">
            <p class="text-lg font-medium leading-8 text-gray-800">
                A good interface does not need to be busy. It needs to be clear, predictable, and comfortable to read.
            </p>
            <p class="text-base leading-8 text-gray-700">
                When every page uses the same spacing, borders, and type sizes, readers stop thinking about the layout and focus on the content. Tailwind makes this easier because the values come from one shared scale.
            </p>
            <p class="text-base leading-8 text-gray-700">
                Start with the parts that appear most often, such as buttons, inputs, and cards. Once those feel right, new pages come together much faster.
            </p>

            <blockquote class="my-8 border-l-4 border-gray-800 bg-gray-50 px-6 py-5">
                <i class="fa-solid fa-quote-left text-gray-400" aria-hidden="true"></i>
                <p class="mt-2 text-xl font-semibold leading-relaxed text-gray-800 sm:text-2xl">
                    Consistency is what makes a simple design feel finished.
                </p>
            </blockquote>

            <p class="text-base leading-8 text-gray-700">
                Finally, check the page on a small screen. A layout that works on a phone usually works well everywhere else.
            </p>
        </div>

        <!-- Aksi: like, comment, save -->
        <div class="flex items-center justify-between gap-3 border-t border-gray-200 px-5 py-4 sm:px-10">
            <div class="flex items-center gap-2">
                <button type="button" class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 sm:px-4">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    <span class="sr-only sm:not-sr-only">Like</span>
                    <span class="text-gray-400">24</span>
                </button>
                <a href="#comments" class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 sm:px-4">
                    <i class="fa-regular fa-comment" aria-hidden="true"></i>
                    <span class="sr-only sm:not-sr-only">Comment</span>
                    <span class="text-gray-400">3</span>
                </a>
            </div>
            <button type="button" class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 sm:px-4">
                <i class="fa-regular fa-bookmark" aria-hidden="true"></i>
                <span class="sr-only sm:not-sr-only">Save</span>
            </button>
        </div>

        <!-- Tags -->
        <footer class="border-t border-gray-200 px-5 py-4 sm:px-10">
            <ul class="flex flex-wrap gap-2" aria-label="Tags">
                <li class="rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs text-gray-600">#laravel</li>
                <li class="rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs text-gray-600">#tailwind</li>
                <li class="rounded-md border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs text-gray-600">#web</li>
            </ul>
        </footer>
    </article>

    <!-- Komentar -->
    <section id="comments" class="rounded-lg border border-gray-200 bg-white p-5 sm:px-10 sm:py-8">
        <h2 class="text-base font-semibold text-gray-800">Comments (3)</h2>

        <div class="mt-4">
            <label for="comment" class="sr-only">Write a comment</label>
            <textarea id="comment" rows="3" placeholder="Write a comment..."
                      class="w-full resize-y rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800"></textarea>
            <div class="mt-2 flex justify-end">
                <button type="button" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700">Post comment</button>
            </div>
        </div>

        <ul class="mt-4 divide-y divide-gray-200 border-t border-gray-200">
            <li class="flex gap-3 py-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700" aria-hidden="true">S</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline gap-x-2">
                        <p class="text-sm font-medium text-gray-800">Sarah Wijaya</p>
                        <span class="text-xs text-gray-400">2 hours ago</span>
                    </div>
                    <p class="mt-1 text-sm leading-6 text-gray-700">Very clear explanation. The tip about starting with buttons and inputs really helps.</p>
                    <button type="button" class="mt-1 text-xs font-medium text-gray-500 hover:text-gray-800">Reply</button>
                </div>
            </li>
            <li class="flex gap-3 py-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700" aria-hidden="true">B</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline gap-x-2">
                        <p class="text-sm font-medium text-gray-800">Budi Santoso</p>
                        <span class="text-xs text-gray-400">5 hours ago</span>
                    </div>
                    <p class="mt-1 text-sm leading-6 text-gray-700">I tried this on my own project and the pages look much more consistent now.</p>
                    <button type="button" class="mt-1 text-xs font-medium text-gray-500 hover:text-gray-800">Reply</button>
                </div>
            </li>
            <li class="flex gap-3 py-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700" aria-hidden="true">M</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline gap-x-2">
                        <p class="text-sm font-medium text-gray-800">Maya Putri</p>
                        <span class="text-xs text-gray-400">1 day ago</span>
                    </div>
                    <p class="mt-1 text-sm leading-6 text-gray-700">Can you write a follow-up about dark mode?</p>
                    <button type="button" class="mt-1 text-xs font-medium text-gray-500 hover:text-gray-800">Reply</button>
                </div>
            </li>
        </ul>
    </section>
</div>
</body>
</html>

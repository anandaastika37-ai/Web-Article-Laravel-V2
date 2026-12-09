<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Make Article</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-700">
    <main class="mx-auto w-full max-w-3xl px-4 py-8">
        <h1 class="mt-3 text-2xl font-bold text-gray-800">Write Article</h1>
        <p class="mt-1 text-sm text-gray-500">Fill in the content first, then set the details before saving.</p>

        <form action="{{ route('article.create') }}" method="POST" class="mt-6 space-y-6">
            @csrf

            {{-- Content --}}
            <section class="space-y-5 rounded-lg border border-gray-200 bg-white p-5 sm:p-6">
                <h2 class="text-base font-semibold text-gray-800">Content</h2>

                <div>
                    <label for="headline" class="mb-1.5 block text-sm font-medium text-gray-700">Headline</label>
                    <input type="text" id="headline" name="headline" maxlength="255"
                           placeholder="The main title of your article"
                           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800 
                           form-control @error('headline') is-invalid @enderror">
                           @error('headline')
                            <span>{$massage}</span>
                           @enderror
                </div>

                <div>
                    <label for="subheadline" class="mb-1.5 block text-sm font-medium text-gray-700">Subheadline</label>
                    <input type="text" id="subheadline" name="subheadline" maxlength="255"
                           placeholder="A supporting line under the headline"
                           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                </div>

                <div>
                    <label for="lead" class="mb-1.5 block text-sm font-medium text-gray-700">Lead</label>
                    <textarea id="lead" name="lead" rows="3" maxlength="255"
                              placeholder="A short opening that tells readers what the article is about"
                              class="w-full resize-y rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800"></textarea>
                    <p class="mt-1.5 text-xs text-gray-500">Up to 255 characters.</p>
                </div>

                <div>
                    <label for="body_content" class="mb-1.5 block text-sm font-medium text-gray-700">Body</label>
                    <textarea id="body_content" name="body_content" rows="12"
                              placeholder="Write your article here..."
                              class="w-full resize-y rounded-md border border-gray-300 bg-white px-3 py-2 text-sm leading-relaxed text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800"></textarea>
                </div>

                <div>
                    <label for="quote" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Quote <span class="font-normal text-gray-400">(optional)</span>
                    </label>
                    <input type="text" id="quote" name="quote" maxlength="255"
                           placeholder="A highlighted line from the article"
                           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                </div>
            </section>

            {{-- Details --}}
            <section class="rounded-lg border border-gray-200 bg-white p-5 sm:p-6">
                <h2 class="mb-5 text-base font-semibold text-gray-800">Details</h2>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category_id" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Category <span class="font-normal text-gray-400">(optional)</span>
                        </label>
                        <select id="category_id" name="category_id"
                                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                            <option value="">No category</option>
                            {{-- Ganti dengan @foreach ($categories as $category) dari database --}}
                            <option value="1">Technology</option>
                            <option value="2">Education</option>
                            <option value="3">Business</option>
                            <option value="4">Lifestyle</option>
                            <option value="5">Sports</option>
                            <option value="6">Entertainment</option>
                            <option value="7">Politics</option>
                        </select>
                    </div>

                    <div>
                        <label for="reading_time" class="mb-1.5 block text-sm font-medium text-gray-700">Reading time</label>
                        <div class="relative">
                            <input type="number" id="reading_time" name="reading_time" min="1" placeholder="5"
                                   class="w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm text-gray-400">min</span>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="tags" class="mb-1.5 block text-sm font-medium text-gray-700">
                            Tags <span class="font-normal text-gray-400">(optional)</span>
                        </label>
                        <input type="text" id="tags" name="tags" maxlength="255"
                               placeholder="laravel, tailwind, web"
                               class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:border-gray-800 focus:outline-none focus:ring-1 focus:ring-gray-800">
                        <p class="mt-1.5 text-xs text-gray-500">Separate tags with commas.</p>
                    </div>

                    <fieldset class="sm:col-span-2">
                        <legend class="mb-1.5 block text-sm font-medium text-gray-700">Visibility</legend>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <input type="radio" id="status_public" name="status" value="public" class="peer sr-only">
                                <label for="status_public"
                                       class="flex h-full cursor-pointer items-start gap-3 rounded-md border border-gray-300 bg-white p-3 transition hover:bg-gray-50 peer-checked:border-gray-800 peer-checked:bg-gray-50 peer-checked:ring-1 peer-checked:ring-gray-800 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-gray-800">
                                    <i class="fa-solid fa-globe mt-0.5 w-5 text-center text-gray-500" aria-hidden="true"></i>
                                    <span>
                                        <span class="block text-sm font-medium text-gray-800">Public</span>
                                        <span class="mt-0.5 block text-xs text-gray-500">Visible to everyone as soon as you save.</span>
                                    </span>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="status_draft" name="status" value="draft" class="peer sr-only" checked>
                                <label for="status_draft"
                                       class="flex h-full cursor-pointer items-start gap-3 rounded-md border border-gray-300 bg-white p-3 transition hover:bg-gray-50 peer-checked:border-gray-800 peer-checked:bg-gray-50 peer-checked:ring-1 peer-checked:ring-gray-800 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-gray-800">
                                    <i class="fa-solid fa-file-pen mt-0.5 w-5 text-center text-gray-500" aria-hidden="true"></i>
                                    <span>
                                        <span class="block text-sm font-medium text-gray-800">Draft</span>
                                        <span class="mt-0.5 block text-xs text-gray-500">Only you can see it until you make it public.</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </section>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3">
                <a href="/manage"
                   class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
                    <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save article
                </button>
            </div>
        </form>
    </main>
</body>
</html>

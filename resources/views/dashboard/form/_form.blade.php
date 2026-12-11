@php
    $article ??= null;

    // Urutan prioritas: old() (setelah validasi gagal) -> nilai model -> default.
    $val = fn (string $key, $default = null) => old($key, data_get($article, $key, $default));

    // Class input tunggal: border berubah merah kalau field punya error.
    $input = fn (string $name, string $extra = '') => trim(
        'w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-700 shadow-sm transition placeholder:text-gray-400 focus:outline-none focus:ring-1 '
        . $extra . ' '
        . ($errors->has($name)
            ? 'border-red-500 focus:border-red-600 focus:ring-red-600'
            : 'border-gray-300 focus:border-gray-800 focus:ring-gray-800')
    );

    $label  = 'mb-1.5 block text-sm font-medium text-gray-700';
    $status = $val('status', 'draft');
@endphp

@if ($errors->any())
    <div role="alert" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-medium">Some fields need your attention.</p>
        <p class="mt-0.5">Check the highlighted fields below and try again.</p>
    </div>
@endif

{{-- Content --}}
<section class="space-y-5 rounded-lg border border-gray-200 bg-white p-5 sm:p-6">
    <h2 class="text-base font-semibold text-gray-800">Content</h2>

    <div>
        <label for="headline" class="{{ $label }}">Headline</label>
        <input type="text" id="headline" name="headline" value="{{ $val('headline') }}" maxlength="255"
               placeholder="The main title of your article"
               class="{{ $input('headline') }}"
               @error('headline') aria-invalid="true" aria-describedby="headline-error" @enderror>
        @error('headline')
            <p id="headline-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="subheadline" class="{{ $label }}">Subheadline</label>
        <input type="text" id="subheadline" name="subheadline" value="{{ $val('subheadline') }}" maxlength="255"
               placeholder="A supporting line under the headline"
               class="{{ $input('subheadline') }}"
               @error('subheadline') aria-invalid="true" aria-describedby="subheadline-error" @enderror>
        @error('subheadline')
            <p id="subheadline-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="lead" class="{{ $label }}">Lead</label>
        <textarea id="lead" name="lead" rows="3" maxlength="255"
                  placeholder="A short opening that tells readers what the article is about"
                  class="{{ $input('lead', 'resize-y') }}"
                  aria-describedby="lead-hint @error('lead') lead-error @enderror"
                  @error('lead') aria-invalid="true" @enderror>{{ $val('lead') }}</textarea>
        <p id="lead-hint" class="mt-1.5 text-xs text-gray-500">Up to 255 characters.</p>
        @error('lead')
            <p id="lead-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="body_content" class="{{ $label }}">Body</label>
        <textarea id="body_content" name="body_content" rows="12"
                  placeholder="Write your article here..."
                  class="{{ $input('body_content', 'resize-y leading-relaxed') }}"
                  @error('body_content') aria-invalid="true" aria-describedby="body_content-error" @enderror>{{ $val('body_content') }}</textarea>
        @error('body_content')
            <p id="body_content-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="quote" class="{{ $label }}">
            Quote <span class="font-normal text-gray-400">(optional)</span>
        </label>
        <input type="text" id="quote" name="quote" value="{{ $val('quote') }}" maxlength="255"
               placeholder="A highlighted line from the article"
               class="{{ $input('quote') }}"
               @error('quote') aria-invalid="true" aria-describedby="quote-error" @enderror>
        @error('quote')
            <p id="quote-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</section>

{{-- Details --}}
<section class="rounded-lg border border-gray-200 bg-white p-5 sm:p-6">
    <h2 class="mb-5 text-base font-semibold text-gray-800">Details</h2>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="category_id" class="{{ $label }}">
                Category <span class="font-normal text-gray-400">(optional)</span>
            </label>
            <select id="category_id" name="category_id"
                    class="{{ $input('category_id') }}"
                    @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                            @selected((string) $val('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p id="category_id-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reading_time" class="{{ $label }}">Reading time</label>
            <div class="relative">
                <input type="number" id="reading_time" name="reading_time" value="{{ $val('reading_time') }}"
                       min="1" inputmode="numeric" placeholder="5"
                       class="{{ $input('reading_time', 'pr-12') }}"
                       @error('reading_time') aria-invalid="true" aria-describedby="reading_time-error" @enderror>
                <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm text-gray-400">min</span>
            </div>
            @error('reading_time')
                <p id="reading_time-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="tags" class="{{ $label }}">
                Tags <span class="font-normal text-gray-400">(optional)</span>
            </label>
            <input type="text" id="tags" name="tags" value="{{ $val('tags') }}" maxlength="255"
                   placeholder="laravel, tailwind, web"
                   class="{{ $input('tags') }}"
                   aria-describedby="tags-hint @error('tags') tags-error @enderror"
                   @error('tags') aria-invalid="true" @enderror>
            <p id="tags-hint" class="mt-1.5 text-xs text-gray-500">Separate tags with commas.</p>
            @error('tags')
                <p id="tags-error" class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <fieldset class="sm:col-span-2">
            <legend class="{{ $label }}">Visibility</legend>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <input type="radio" id="status_public" name="status" value="public"
                           class="peer sr-only" @checked($status === 'public')>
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
                    <input type="radio" id="status_draft" name="status" value="draft"
                           class="peer sr-only" @checked($status === 'draft')>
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

            @error('status')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </fieldset>
    </div>
</section>

{{-- Actions --}}
<div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
    <a href="/manage"
       class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
        Cancel
    </a>
    <button type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-md bg-gray-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800 focus-visible:ring-offset-2">
        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
        {{ $article ? 'Save changes' : 'Save article' }}
    </button>
</div>

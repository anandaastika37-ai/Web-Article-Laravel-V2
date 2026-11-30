<x-layout>
    <header>
        <ul class="flex items-center text-xl gap-5 p-2 overflow-x-auto whitespace-nowrap"
            style="scrollbar-width: none; -ms-overflow-style: none;">
            @foreach ($categories as $category)
                <li>{{ $category->name }}</li>
            @endforeach

        </ul>
    </header>
    <div class="">
        @foreach ($allArticle as $article)
            <x-card-article :article="$article"></x-card-article>
        @endforeach
    </div>
</x-layout>

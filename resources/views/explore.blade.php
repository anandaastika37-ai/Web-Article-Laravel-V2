<x-layout>
    <div class="w-full mt-10 flex items-center justify-center flex-col">
        <section class="w-[90%] flex items-center justify-center gap-4 flex-col">
            @foreach ($articles as $article)
                <x-card-article :article="$article"></x-card-article>
            @endforeach
        </section>
    </div>
</x-layout>

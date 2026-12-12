<x-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <section aria-label="Daftar artikel">
            @if ($hasArticles)
                {{-- 1 kolom di mobile, 2 di tablet, 3 di desktop --}}
                <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-2">
                    @foreach ($publicArticles as $article)
                        <x-card-article :article="$article" />
                    @endforeach
                </div>

                {{-- Tampil otomatis hanya jika $articles memakai paginate() --}}
                @if ($publicArticles->hasPages())
                    <div class="mt-12 flex items-center gap-2 justify-center">
                        <ul>
                            <li class="list-none">{{ $publicArticles->links() }}</li>
                        </ul>
                    </div>
                @endif
            @else
                <p class="py-20 text-center text-sm text-gray-500">Belum ada artikel untuk ditampilkan.</p>
            @endif
        </section>
    </div>
</x-layout>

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

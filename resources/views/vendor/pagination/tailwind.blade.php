@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col items-center gap-3">

        <div class="flex items-center gap-1">

            {{-- Tombol sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-full border border-gray-200 text-gray-300">
                    <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition-colors hover:border-blue-900 hover:text-blue-900">
                    <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
                </a>
            @endif

            {{-- Posisi halaman, hanya tampil di HP --}}
            <span class="px-3 text-sm font-medium text-gray-700 sm:hidden">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            {{-- Nomor halaman, tampil di layar besar --}}
            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($elements as $element)
                    {{-- Titik-titik pemisah --}}
                    @if (is_string($element))
                        <span class="flex h-9 w-9 items-center justify-center text-sm text-gray-400">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Daftar nomor --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                    class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-900 text-sm font-semibold text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-medium text-gray-700 transition-colors hover:bg-blue-50 hover:text-blue-900">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Tombol berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                    class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition-colors hover:border-blue-900 hover:text-blue-900">
                    <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                </a>
            @else
                <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-full border border-gray-200 text-gray-300">
                    <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
                </span>
            @endif
        </div>

        {{-- Info jumlah data --}}
        @if ($paginator->firstItem())
            <p class="text-xs text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-700">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-semibold text-gray-700">{{ $paginator->total() }}</span>
                hasil
            </p>
        @endif
    </nav>
@endif

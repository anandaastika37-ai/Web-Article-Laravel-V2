<header id="navbar"
    class="sticky top-0 z-50 border-b border-gray-200 bg-white/85 backdrop-blur supports-[backdrop-filter]:bg-white/70">

    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8"
        aria-label="Navigasi utama">

        {{-- Logo (md:flex-1 supaya menu tepat berada di tengah) --}}
        <div class="md:flex-1">
            <a href="/" class="inline-block text-xl font-bold tracking-tight text-gray-900 sm:text-2xl">
                WordToday
            </a>
        </div>

        {{-- Menu: dropdown gelap di mobile, baris horizontal di tengah pada desktop --}}
        <div id="navbarMobile"
            class="absolute inset-x-0 top-full hidden border-b border-gray-800 bg-gray-900 p-3 shadow-lg
                   md:static md:block md:border-0 md:bg-transparent md:p-0 md:shadow-none">

            <ul class="flex flex-col gap-1 md:flex-row md:items-center md:gap-1">
                <x-list-navbar href="/" :active="request()->is('/')">Home</x-list-navbar>
                <x-list-navbar href="/explore" :active="request()->is('explore*')">Explore</x-list-navbar>
                <x-list-navbar href="/category" :active="request()->is('category*')">Category</x-list-navbar>
                <x-list-navbar href="/aboutUs" :active="request()->is('aboutUs')">About Us</x-list-navbar>
            </ul>

            {{-- Aksi akun khusus mobile (di desktop tampil di sisi kanan navbar) --}}
            <div class="mt-3 border-t border-gray-700 pt-3 md:hidden">
                @guest
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}"
                            class="rounded-full border border-gray-600 px-4 py-2 text-center text-sm font-semibold text-gray-200 transition hover:border-white hover:text-white">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="rounded-full bg-white px-4 py-2 text-center text-sm font-semibold text-gray-900 transition hover:bg-gray-200">
                            Sign Up
                        </a>
                    </div>
                @endguest

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-400 transition hover:bg-gray-800">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        {{-- Sisi kanan: akun + tombol hamburger --}}
        <div class="flex items-center justify-end gap-2 md:flex-1">
            @guest
                <div class="hidden items-center gap-2 md:flex">
                    <a href="{{ route('login') }}"
                        class="rounded-full border border-gray-300 px-4 py-1.5 text-sm font-semibold text-gray-700 transition hover:border-gray-900 hover:text-gray-900">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-gray-900 px-4 py-1.5 text-sm font-semibold text-white transition hover:bg-gray-700">
                        Sign Up
                    </a>
                </div>
            @endguest

            @auth
                <a href="{{ route('dashboard.main-dashboard') }}"
                    class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 transition bg-gray-100">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-900 text-xs font-bold text-white">
                        {{ mb_strtoupper(mb_substr(auth()->user()->username, 0, 1)) }}
                    </span>
                    <span class="max-w-[5.5rem] truncate text-sm font-semibold text-gray-800 sm:max-w-[10rem]">
                        {{ auth()->user()->username }}
                    </span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                    @csrf
                    <button type="submit"
                        class="rounded-full px-3 py-1.5 text-sm font-semibold text-red-600 transition bg-red-50">
                        Logout
                    </button>
                </form>
            @endauth

            {{-- Hamburger (hanya mobile). Memakai SVG inline, bukan Font Awesome. --}}
            <button type="button" id="menu"
                class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-900 transition hover:bg-gray-100 md:hidden"
                aria-controls="navbarMobile" aria-expanded="false" aria-label="Buka menu">
                <svg data-menu-icon="open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" class="h-6 w-6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
                <svg data-menu-icon="close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor" class="hidden h-6 w-6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </nav>
</header>

<script>
    (() => {
        const header = document.getElementById('navbar');
        const button = document.getElementById('menu');
        const panel = document.getElementById('navbarMobile');
        if (!header || !button || !panel) return;

        const iconOpen = button.querySelector('[data-menu-icon="open"]');
        const iconClose = button.querySelector('[data-menu-icon="close"]');

        const setOpen = (open) => {
            panel.classList.toggle('hidden', !open);
            button.setAttribute('aria-expanded', String(open));
            button.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
            iconOpen.classList.toggle('hidden', open);
            iconClose.classList.toggle('hidden', !open);
        };

        button.addEventListener('click', () => {
            setOpen(button.getAttribute('aria-expanded') !== 'true');
        });

        // Tutup saat klik di luar navbar atau tekan Escape
        document.addEventListener('click', (e) => {
            if (!header.contains(e.target)) setOpen(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setOpen(false);
        });

        // Reset state saat layar melebar ke ukuran desktop
        window.matchMedia('(min-width: 768px)').addEventListener('change', (e) => {
            if (e.matches) setOpen(false);
        });
    })();
</script>

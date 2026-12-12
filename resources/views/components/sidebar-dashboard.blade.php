{{-- Top bar: hanya tampil di mobile --}}
<header class="sticky top-0 z-30 flex h-16 items-center gap-2 border-b border-gray-200 bg-white px-4 lg:hidden">
    <button type="button" id="sidebar-open"
            aria-label="Buka navigasi" aria-controls="sidebar" aria-expanded="false"
            class="-ml-2 flex h-10 w-10 items-center justify-center rounded-md text-xl text-gray-700 transition hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>
    <h2 class="text-lg font-bold text-gray-700">Dashboard</h2>
</header>

{{-- Overlay di belakang drawer (mobile) --}}
<div id="sidebar-overlay" aria-hidden="true"
     class="pointer-events-none fixed inset-0 z-40 bg-gray-900/60 opacity-0 transition-opacity duration-300 motion-reduce:transition-none lg:hidden"></div>

{{-- Sidebar / drawer --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col bg-gray-900 transition-transform duration-300 ease-out motion-reduce:transition-none lg:w-64 lg:translate-x-0 lg:transition-none">

    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-4">
        <a href="/main"
           class="flex min-w-0 items-center gap-3 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-700 text-white">
                <i class="fa-solid fa-pen-nib" aria-hidden="true"></i>
            </span>
            <span class="truncate text-base font-semibold text-white">Dashboard</span>
        </a>

        <button type="button" id="sidebar-close" aria-label="Tutup navigasi"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md text-gray-400 transition hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white lg:hidden">
            <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
        </button>
    </div>

    {{-- Navigasi --}}
    <nav aria-label="Dashboard" class="flex min-h-0 flex-1 flex-col">
        <ul class="flex flex-1 flex-col gap-1 overflow-y-auto px-3 py-4">
            <x-list-navbar-dashboard href="/main" :active="request()->is('main*')" icon="fa-chart-column">Main</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/manage" :active="request()->is('manage*')" icon="fa-file-pen">Manage Article</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/notification" :active="request()->is('notification*')" icon="fa-bell">Notification</x-list-navbar-dashboard>

            <li aria-hidden="true" class="my-2 border-t border-white/10"></li>

            <x-list-navbar-dashboard href="/profile" :active="request()->is('profile*')" icon="fa-user-gear">Profile</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/setting" :active="request()->is('setting*')" icon="fa-gear">Setting</x-list-navbar-dashboard>
        </ul>

        <ul class="shrink-0 border-t border-white/10 px-3 py-3">
            <x-list-navbar-dashboard href="/" icon="fa-arrow-left">Back to home</x-list-navbar-dashboard>
        </ul>
    </nav>

    @auth
        <div class="flex shrink-0 items-center gap-3 border-t border-white/10 px-5 py-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-700 text-sm font-semibold text-white">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-gray-400">{{ auth()->user()->email }}</p>
            </div>
        </div>
    @endauth
</aside>

<script>
    (() => {
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('sidebar-overlay');
        const openBtn  = document.getElementById('sidebar-open');
        const closeBtn = document.getElementById('sidebar-close');
        const desktop  = window.matchMedia('(min-width: 1024px)');

        const isOpen = () => openBtn.getAttribute('aria-expanded') === 'true';

        // Drawer yang tertutup di mobile tidak boleh bisa difokus keyboard / dibaca screen reader
        const syncInert = (open) => { sidebar.inert = !desktop.matches && !open; };

        function setOpen(open, restoreFocus = true) {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.classList.toggle('opacity-0', !open);
            overlay.classList.toggle('pointer-events-none', !open);
            overlay.classList.toggle('opacity-100', open);
            document.body.classList.toggle('overflow-hidden', open);
            openBtn.setAttribute('aria-expanded', String(open));
            syncInert(open);

            if (open) closeBtn.focus({ preventScroll: true });
            else if (restoreFocus) openBtn.focus({ preventScroll: true });
        }

        openBtn.addEventListener('click', () => setOpen(true));
        closeBtn.addEventListener('click', () => setOpen(false));
        overlay.addEventListener('click', () => setOpen(false));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) setOpen(false);
        });

        // Fokus tetap berputar di dalam drawer saat terbuka
        sidebar.addEventListener('keydown', (e) => {
            if (e.key !== 'Tab' || desktop.matches) return;
            const items = sidebar.querySelectorAll('a[href], button:not([disabled])');
            const first = items[0];
            const last  = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        });

        // Layar dibesarkan ke desktop: reset state drawer
        desktop.addEventListener('change', () => setOpen(false, false));

        syncInert(false);
    })();
</script>

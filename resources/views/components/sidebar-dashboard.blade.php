<header class="sticky top-0 z-50 flex h-16 w-full items-center justify-between border-b border-gray-200 bg-white px-4">
    <h2 class="text-xl font-bold text-gray-700">Dashboard</h2>

    <button type="button" id="menu"
            aria-label="Toggle navigation" aria-controls="navbar" aria-expanded="false"
            class="flex h-10 w-10 items-center justify-center rounded-md text-xl text-gray-700 transition hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-800">
        <i class="fa-solid fa-bars" id="menu-icon" aria-hidden="true"></i>
    </button>

    <nav id="navbar" aria-label="Dashboard"
         class="absolute inset-x-0 top-full hidden max-h-[calc(100vh-4rem)] overflow-y-auto bg-gray-800 p-4 shadow-lg">
        <ul class="flex flex-col gap-1">
            <x-list-navbar-dashboard href="/main" :active="request()->is('main*')" icon="fa-chart-column">Main</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/manage" :active="request()->is('manage*')" icon="fa-file-pen">Manage Article</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/notification" :active="request()->is('notification*')" icon="fa-bell">Notification</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/profile" :active="request()->is('profile*')" icon="fa-user-gear">Profile</x-list-navbar-dashboard>
            <x-list-navbar-dashboard href="/setting" :active="request()->is('setting*')" icon="fa-gear">Setting</x-list-navbar-dashboard>

            <li aria-hidden="true" class="my-2 border-t border-gray-700"></li>

            <x-list-navbar-dashboard href="/" icon="fa-arrow-left">Back to home</x-list-navbar-dashboard>
        </ul>
    </nav>
</header>

<script>
    (() => {
        const menu = document.getElementById('menu');
        const icon = document.getElementById('menu-icon');
        const navbar = document.getElementById('navbar');

        function setMenu(open) {
            navbar.classList.toggle('hidden', !open);
            icon.classList.toggle('fa-bars', !open);
            icon.classList.toggle('fa-xmark', open);
            menu.setAttribute('aria-expanded', open);
        }
        menu.addEventListener('click', () => {
            setMenu(menu.getAttribute('aria-expanded') !== 'true');
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setMenu(false);
        });
        document.addEventListener('click', (e) => {
            if (!navbar.contains(e.target) && !menu.contains(e.target)) setMenu(false);
        });
    })();
</script>

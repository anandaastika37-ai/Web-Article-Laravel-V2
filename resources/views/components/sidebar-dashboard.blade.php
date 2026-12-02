<aside class="bg-white flex items-center justify-between px-4 h-15">
    <header>
        <h2 class="font-bold text-xl text-gray-700">Dashboard</h2>
    </header>
    <ul class="flex-col items-start gap-3 absolute top-16 right-0 text-white w-full p-5 bg-gray-800 hidden" id="navbar">
        <x-list-navbar-dashboard href="/main" :active="request()->is('main*')" icon="fa-chart-column">Main</x-list-navbar-dashboard>
        <x-list-navbar-dashboard href="/manage" :active="request()->is('manage*')" icon="fa-file-pen">Manage Article</x-list-navbar-dashboard>
        <x-list-navbar-dashboard href="/notification" :active="request()->is('notification*')" icon="fa-bell">Notification</x-list-navbar-dashboard>
        <x-list-navbar-dashboard href="/profile" :active="request()->is('profile*')" icon="fa-user-gear">Profile</x-list-navbar-dashboard>
        <x-list-navbar-dashboard href="/setting" :active="request()->is('setting*')" icon="fa-gear">Setting</x-list-navbar-dashboard>
        <li><a href="/"><i class="fa-solid fa-arrow-left"></i> Back to home</a></li>
    </ul>
    <i class="fa-solid fa-bars cursor-pointer" id="menu"></i>
</aside>


<script>
    (() => {
        const menu = document.getElementById('menu');
        const icon = document.getElementById('menu-icon');
        const navbar = document.getElementById('navbar');

        function toggleMenu() {
            const isOpen = navbar.classList.toggle('flex');
            navbar.classList.toggle('hidden', !isOpen);

            icon.classList.remove('fa-bars', !isOpen);
            icon.classList.add('fa-xmark', isOpen);
            menu.setAttribute('aria-expanded', isOpen);
        }

        menu.addEventListener('click', toggleMenu);
    })();
</script>

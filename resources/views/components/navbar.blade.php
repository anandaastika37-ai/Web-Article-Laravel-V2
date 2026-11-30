<nav class="flex items-center justify-between bg-white h-16 px-6 sticky top-0 z-10">
    <div class="logo">
        <span class="text-2xl font-bold text-gray-900">WordToday</span>
    </div>
    <div class="list-navbar w-full">
        <ul class="absolute hidden flex-col items-start gap-4 top-16 left-0 bg-gray-900 w-full py-6 px-3
           md:static md:flex md:flex-row md:items-center md:bg-transparent md:p-0 md:w-auto" id="navbarMobile">
            <x-list-navbar href="/" :active="request()->is('/')">Home
                <i class="fa-solid fa-caret-right"></i>
            </x-list-navbar>
            <x-list-navbar href="/explore" :active="request()->is('explore')">Explore
                <i class="fa-solid fa-caret-right"></i>
            </x-list-navbar>
            <x-list-navbar href="/category" :active="request()->is('category')">Category
                <i class="fa-solid fa-caret-right"></i>
            </x-list-navbar>
            <x-list-navbar href="/aboutUs" :active="request()->is('aboutUs')">About Us
                <i class="fa-solid fa-caret-right"></i>
            </x-list-navbar>
        </ul>
    </div>
    <div class="auth">
        <div class="btn-auth flex items-center justify-center gap-2 w-40">
            <span class="border border-gray-500 text-gray-600 font-semibold px-2.5 py-1.5 text-xs rounded-2xl font-roboto hover:border-gray-900 hover:text-gray-900"><a href="/login">Login</a></span>
            <span class="bg-black text-gray-100 px-2.5 py-1.5 text-xs rounded-2xl font-roboto  hover:bg-gray-600 font-semibold"><a href="/signUp">Sign Up</a></span>
        </div>
        <div class="profile hidden">
            <div class="img-profile">
                <img src="" alt="">
            </div>
            <span class="username">Ananda Astika</span>
        </div>
    </div>
        <div class="humberger md:hidden text-xl text-black" id="menu"><i class="fa-solid fa-bars"></i></div>
</nav>

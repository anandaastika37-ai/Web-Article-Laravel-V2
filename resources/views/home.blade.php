<x-layout>
    <div class="home-container w-full flex flex-col items-center gap-4 mt-8">
        <div class="intro w-[90%] flex items-center flex-col justify-center gap-2">
            <div class="section-news-first relative">
                    <span class="absolute m-1 bg-white text-[12px] text-gray-600 rounded-md font-bold py-1 px-2">Teknologi</span>
                    <div class="absolute top-0 right-0 flex flex-col items-center m-2 bg-gray-800/30 rounded-xl p-2">
                        <button><i class="fa-regular fa-heart text-[13px] text-white"></i></button>
                        <button><i class="fa-regular fa-bookmark text-[13px] text-white"></i></button>
                    </div>
                    <div class="deskripsi absolute bottom-0 p-3 bg-gray-900/3 backdrop-blur-sm">
                        <h4 class="text-xl font-bold text-gray-100 font-jakarta">Perkembangan Robotika dalam Dunia Industri</h4>
                        <p class=" mt-1.5 font-dm-sans text-gray-300 text-base/2.5">Inovasi kesehatan digital mempermudah masyarakat</p>
                    </div>
                <img class="w-full rounded-md" src="{{ asset('img/pexels-thepaintedsquare-4199662.jpg') }}" alt="">
            </div>
            <div class="flex gap-2 w-full">
                <div class="section-news-second w-[50%] relative ">
                    <span class="absolute m-1 bg-white text-[9px] text-gray-600 rounded-md font-bold p-1">Teknologi</span>
                    <div class="absolute top-0 right-0 flex flex-col items-center m-1 bg-gray-800/30 rounded-xl p-1">
                        <button><i class="fa-regular fa-heart text-[13px] text-white"></i></button>
                        <button><i class="fa-regular fa-bookmark text-[13px] text-white"></i></button>
                    </div>
                    <div class="deskripsi absolute bottom-0 p-1 bg-gray-900/3 backdrop-blur-sm">
                        <h4 class="text-[12px] font-bold text-gray-100 font-jakarta text-base/3.5">Perkembangan Robotika dalam Dunia Industri</h4>
                        <p class="text-[10px] mt-1.5 font-dm-sans text-gray-300 text-base/2.5">Inovasi kesehatan digital mempermudah masyarakat</p>
                    </div>
                    <img class="rounded-md" src="{{ asset('img/pexels-thepaintedsquare-4199662.jpg') }}" alt="">
                </div>
                <div class="section-news-third w-[50%] relative">
                    <span class="absolute m-1 bg-white text-[9px] text-gray-600 rounded-md font-bold p-1">Teknologi</span>
                    <div class="absolute top-0 right-0 flex flex-col items-center m-1 bg-gray-800/30 rounded-xl p-1">
                        <button><i class="fa-regular fa-heart text-[13px] text-white"></i></button>
                        <button><i class="fa-regular fa-bookmark text-[13px] text-white"></i></button>
                    </div>
                    <div class="deskripsi absolute bottom-0 p-1 bg-gray-900/3 backdrop-blur-sm">
                        <h4 class="text-[12px] font-bold text-gray-100 font-jakarta text-base/3.5">Perkembangan Robotika dalam Dunia Industri</h4>
                        <p class="text-[10px] mt-1.5 font-dm-sans text-gray-300 text-base/2.5">Inovasi kesehatan digital mempermudah masyarakat</p>
                    </div>
                    <img class="rounded-md" src="{{ asset('img/pexels-thepaintedsquare-4199662.jpg') }}" alt="">
                </div>
            </div>
        </div>
        <div class="trending w-[90%]">
            <div class="w-full flex items-center justify-between">
                <h3 class="font-bold text-2xl text-gray-800">Trending</h3>
                <a href="" class="group text-blue-600 font-semibold text-sm  flex items-center gap-0">
                    See More
                    <i class="fa-solid fa-chevron-right transition-transform text-xs duration-200 group-hover:translate-x-1"></i>
                </a>
            </div>
            <div class="mt-5 flex items-center gap-2 overflow-x-auto">
                <div class="w-55 shrink-0">
                    <div class="relative">
                        <span class="absolute m-1 bg-white text-[9px] text-gray-600 rounded-md font-bold p-1">Teknologi</span>
                        <img class="w-full rounded-md" src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt="">
                    </div>
                    <div class="description p-1 mt-2">
                        <h4 class="text-[15px] font-bold text-gray-800 font-jakarta text-base/4.5">Perkembangan Robotika dalam Dunia Industri</h4>
                        <p class="text-[13px] mt-1 font-dm-sans text-gray-600 text-base/3.5">Inovasi kesehatan digital mempermudah masyarakat</p>
                    </div>
                    <div class="flex items-center justify-between p-1">
                        <span class="text-[11px] font-medium text-gray-500">2 menit</span>
                        <div class="">
                            <button><i class="fa-regular fa-heart text-[13px] text-gray-600"></i></button>
                            <button><i class="fa-regular fa-bookmark text-[13px] text-gray-600"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="terbaru w-[90%] flex items-center flex-col gap-2">
            <div class="w-full flex items-center justify-between">
                <h3 class="font-bold text-2xl text-gray-800">What's News</h3>
                <a href="" class="group text-blue-600 font-semibold text-sm  flex items-center gap-0">
                    See More
                    <i class="fa-solid fa-chevron-right transition-transform text-xs duration-200 group-hover:translate-x-1"></i>
                </a>
            </div>
            <div class="mt-5 flex items-center gap-2 overflow-x-auto">
                <div class="w-full shrink-0">
                    <div class="relative">
                        <span class="absolute m-1 bg-white text-[9px] text-gray-600 rounded-md font-bold p-1">Teknologi</span>
                        <img class="w-full rounded-md" src="{{ asset('img/pexels-christina99999-29122851.jpg') }}" alt="">
                    </div>
                    <div class="description p-1 mt-2">
                        <h4 class="text-xl font-bold text-gray-800 font-jakarta">Perkembangan Robotika dalam Dunia Industri</h4>
                        <p class="text-sm mt-1 font-dm-sans text-gray-600">Inovasi kesehatan digital mempermudah masyarakat</p>
                    </div>
                    <div class="flex items-center justify-between p-1">
                        <span class="text-xs font-medium text-gray-500">2 menit</span>
                        <div class="">
                            <button><i class="fa-regular fa-heart text-xl text-gray-600"></i></button>
                            <button><i class="fa-regular fa-bookmark text-xl text-gray-600"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="seemore mt-6">
                <a href="" class="group text-blue-600 text-xl flex items-center gap-2">Explore More<i class="fa-solid fa-angles-right group-hover:translate-x-1 transition-all ease-in-out duration-200"></i></a>
            </div>
        </div>
    </div>
</x-layout>

<div class="w-full">
    <div class="w-full overflow-hidden">
        <img src="{{ asset('images/banner.jpg') }}"
             alt="Banner"
             class="w-full h-auto object-cover max-h-[400px]">
    </div>

    <header class="w-full bg-[#123D4B] text-white py-4 px-4 md:px-6">
        <div class="flex justify-between items-center gap-4">

            <div class="flex items-center gap-4 lg:gap-8">
                <img src="/images/komek-icons.svg" class="h-8 md:h-10" alt="Logo">

                <div class="hidden lg:block border-l border-white/20 pl-4">
                    <h3 class="text-xs font-semibold">Казахстан</h3>
                    <p class="text-[10px] text-[#A0AEB7]">улица Тестовая 1</p>
                </div>

                <div class="hidden md:block border-l border-white/20 pl-4">
                    <h3 class="text-xs font-semibold">+7 (775) 000 00 01</h3>
                    <p class="text-[10px] text-[#A0AEB7]">Касса</p>
                </div>
            </div>

            <div class="flex items-center gap-3 md:gap-6">
                <div class="hidden sm:flex gap-3 items-center">
                    <a href="#" class="hover:scale-110 transition-transform"><img src="/images/Facebook.svg" class="h-6" alt="FB"></a>
                    <a href="#" class="hover:scale-110 transition-transform"><img src="/images/Instagram.svg" class="h-6" alt="IG"></a>
                    <a href="#" class="hover:scale-110 transition-transform"><img src="/images/YouTube.svg" class="h-6" alt="YT"></a>
                    <a href="#" class="hover:scale-110 transition-transform"><img src="/images/Vkontakte (VK).svg" class="h-6" alt="FB"></a>

                </div>

                <button class="bg-[#E92B43] hover:bg-[#c92236] px-4 py-2 rounded-full text-[10px] md:text-xs font-medium transition-all shadow-lg active:scale-95 whitespace-nowrap">
                    Мне пришёл билет
                </button>
            </div>
        </div>
    </header>

<nav class="bg-white border-b border-gray-100 px-4 py-3 flex flex-col md:flex-row items-center gap-4">
    <div class="flex gap-6 text-[13px] font-medium text-gray-700 overflow-x-auto no-scrollbar whitespace-nowrap">
        <a href="#" class="text-[#E92B43] border-b-2 border-[#E92B43] pb-1">Афиша</a>
        <a href="#" class="hover:text-[#E92B43] transition">Сеансы</a>
        <a href="#" class="hover:text-[#E92B43] transition">Кинотеатр</a>
        <a href="#" class="hover:text-[#E92B43] transition">Контакты</a>
    </div>

    <div class="flex gap-3">
        <button class="bg-[#E92B43] text-white px-6 py-1.5 rounded-full text-xs font-semibold hover:bg-[#c92236] transition shadow-md">
            Войти
        </button>
        <button class="bg-[#E92B43] text-white px-6 py-1.5 rounded-full text-xs font-semibold hover:bg-[#c92236] transition shadow-md">
            Написать отзыв
        </button>
    </div>
</nav>
</div>

@props(['title', 'genre', 'img', 'sessions' => []])

<div class="flex flex-col group cursor-pointer bg-white rounded-xl">
    <div class="relative rounded-lg overflow-hidden aspect-[2/3]">
        <img src="{{ $img }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $title }}">
    </div>

    <div class="mt-3 min-h-[55px]">
        <h3 class="font-bold text-gray-900 text-[15px] leading-tight line-clamp-2">{{ $title }}</h3>
        <p class="text-gray-400 text-[11px] mt-1 italic">{{ $genre }}</p>
    </div>

    <div class="grid grid-cols-3 gap-1.5 mt-4">
        @foreach($sessions as $session)
            <div class="flex flex-col w-12 items-center">
                <div class="w-full bg-[#E92B43] text-white py-1 rounded-t flex items-center justify-center">
                    <span class="text-[13px] font-bold">{{ $session['time'] }}</span>
                </div>
                <div class="w-full border-x border-b border-gray-200 rounded-b py-0.5 flex flex-col items-center bg-white shadow-sm">
                    <span class="text-[8px] text-gray-600 leading-none">2D {{ $session['price'] }} ₸</span>
                </div>
                <span class="text-[7px] text-gray-400 mt-0.5 ">{{ $session['hall'] }}</span>
            </div>
        @endforeach
    </div>
</div>

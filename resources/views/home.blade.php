@extends('layouts.app')

@section('title', 'Komek')

@section('content')
<div class="px-4 py-2">
    <div class="mb-4 overflow-x-auto no-scrollbar">
        <x-tab-btn />
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-8">
       <x-movie-card
        title="Праздники"
        genre="комедия"
        img="/images/Праздники.jpg"
        :sessions="[
            ['time' => '15:35', 'price' => '1233', 'hall' => 'Зал 3'],
            ['time' => '17:40', 'price' => '3080', 'hall' => 'Зал 6 VIP'],
            ['time' => '19:15', 'price' => '1700', 'hall' => 'Зал 4'],
            ['time' => '21:05', 'price' => '1700', 'hall' => 'Зал 3']
        ]"
    />
        <x-movie-card title="Мег 2: Бездна" genre="экшен, триллер" img="/images/meg.jpg"  :sessions="[
            ['time' => '15:35', 'price' => '1233', 'hall' => 'Зал 3'],
            ['time' => '17:40', 'price' => '3080', 'hall' => 'Зал 6 VIP'],
            ['time' => '19:15', 'price' => '1700', 'hall' => 'Зал 4'],

        ]" />
        <x-movie-card title="Заложники" genre="экшен, триллер" img="/images/Заложники.jpg"  :sessions="[
            ['time' => '15:35', 'price' => '1233', 'hall' => 'Зал 3'],
            ['time' => '17:40', 'price' => '3080', 'hall' => 'Зал 6 VIP'],

        ]" />
        <x-movie-card title="Леди Баг и Супер-Кот" genre="фентези, мультфильм" img="/images/ledi-bag.jpg"  :sessions="[

            ['time' => '19:15', 'price' => '1700', 'hall' => 'Зал 4'],
            ['time' => '21:05', 'price' => '1700', 'hall' => 'Зал 3']
        ]" />
        <x-movie-card title="Когда не загрузилась афиша" genre="комедия" img="/images/не загрузилась.png"  :sessions="[
            ['time' => '15:35', 'price' => '1233', 'hall' => 'Зал 3'],

            ['time' => '21:05', 'price' => '1700', 'hall' => 'Зал 3']
        ]" />
        <x-movie-card title="Руслан и Людмила" genre="анимация" img="/images/ruslan.jpg"  :sessions="[
            ['time' => '21:05', 'price' => '1700', 'hall' => 'Зал 3']
        ]" />
    </div>
</div>
@endsection

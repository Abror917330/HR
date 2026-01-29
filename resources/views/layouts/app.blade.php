<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Komek')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black min-h-screen">
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-fixed"
         style="background-image: url('/images/bg-main.jpg');">
    </div>

    <div class="relative z-10 w-full flex flex-col min-h-screen">
        <div class="w-full max-w-[900px] mx-auto bg-white shadow-2xl flex flex-col min-h-screen">
            <x-header />

            <main class="flex-grow">
                @yield('content')
            </main>

            <x-footer />
        </div>
    </div>
</body>
</html>

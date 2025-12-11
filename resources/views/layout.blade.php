<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Kecantikan</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-image: url("{{ asset('img/bg-pweb.jpg') }}") !important;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    <!-- NAVBAR FEMININE AESTHETIC -->
    <nav class="shadow-lg">
        <div class="w-full p-5 rounded-b-3xl"
             style="background: linear-gradient(to right, #FFB6A9, #FFD2CC);">

            <div class="container mx-auto flex justify-between items-center">

                <!-- LOGO FEMININE AESTHETIC -->
                <div class="flex flex-col leading-tight">
                    <span class="text-xl font-semibold tracking-[0.25em] text-white uppercase drop-shadow-sm">
                        Beauty Product
                    </span>
                    <span class="text-[10px] tracking-[0.4em] text-pink-100 uppercase drop-shadow-sm">
                        est. 2025
                    </span>
                </div>

                <!-- MENU -->
                <a href="{{ route('produk.index') }}"
                   class="text-white text-lg font-semibold hover:text-pink-100 transition">
                    Produk
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container mx-auto mt-8 mb-10">
        @yield('content')
    </div>

</body>
</html>

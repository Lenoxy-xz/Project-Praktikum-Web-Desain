<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Noxy Hotel - Luxury & Elegance</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000000;
            color: #ffffff;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .gold-text { color: #D4AF37; }
        .gold-bg { background-color: #D4AF37; }
        .gold-border { border-color: #D4AF37; }
        
        /* Smooth Transition */
        transition-all { transition: all 0.3s ease; }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <nav class="border-b gold-border bg-black sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-3xl font-serif font-bold gold-shine">NOXY HOTEL</a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('home') }}" class="hover:text-yellow-500 px-3 py-2 rounded-md text-sm font-medium">Beranda</a>
                        <a href="{{ route('rooms') }}" class="hover:text-yellow-500 px-3 py-2 rounded-md text-sm font-medium">Kamar</a>
                        <a href="{{ route('facilities') }}" class="hover:text-yellow-500 px-3 py-2 rounded-md text-sm font-medium">Fasilitas</a>
                        <a href="{{ route('history') }}" class="hover:text-yellow-500 px-3 py-2 rounded-md text-sm font-medium">Riwayat</a>
                        <a href="{{ route('admin.login') }}" class="ml-4 border gold-border gold-text px-4 py-1 rounded-md hover:bg-yellow-600 hover:text-black transition">Panel Admin</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-10">
        @yield('content')
    </main>

    <footer class="bg-zinc-900 border-t gold-border pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="font-serif text-2xl gold-text mb-4">NOXY HOTEL</h2>
            <p class="text-gray-400 mb-6 text-sm">Memberikan pengalaman menginap tak terlupakan dengan sentuhan kemewahan modern.</p>
            <div class="flex justify-center space-x-6 mb-8 text-gray-400">
                <p>Jl. Bimasakti No. 101, Bermuda</p>
                <p>| Telp: (021) 123-456</p>
            </div>
            <p class="text-xs text-gray-600">&copy; 2026 Noxy Hotel. Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
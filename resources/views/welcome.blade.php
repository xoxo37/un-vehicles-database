<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNPOL MONUSCO</title>
    <!-- Tailwind CSS CDN untuk styling yang lebih modern dan responsif -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Menggunakan font Inter dari Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Custom CSS untuk memastikan background image menutupi seluruh halaman */
        .background-image {
            background-image: url('{{ asset('xoxo.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="flex items-center justify-center h-screen background-image text-gray-800">
    <!-- Konten utama dipindahkan langsung ke body tanpa div kotak putih -->
    <div class="flex flex-col items-center text-center space-y-6">
        <!-- Logo UNPOL, diperbaiki menjadi .png -->
        <img src="{{ asset('unpol_logo.png') }}" alt="UNPOL Logo" class="w-28 h-28 md:w-36 md:h-36 object-contain rounded-full border-4 border-white shadow-md">
        
        <!-- Judul dan Subjudul -->
        <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight drop-shadow-lg">Database Logistic Unit</h1>
        <h2 class="text-xl md:text-2xl font-bold text-white drop-shadow-lg">UNPOL MONUSCO</h2>
        
        <!-- Toolkit label -->
        <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-4 py-2 rounded-full tracking-wide">
            Logistics & Records Toolkit
        </span>
        
        <!-- Tombol Dashboard -->
        <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full transition duration-300 ease-in-out transform hover:scale-105 shadow-lg">
            GO TO DASHBOARD
        </a>
    </div>
    
    <!-- Teks Footer -->
    <div class="absolute bottom-4 left-4 right-4 flex flex-col md:flex-row justify-between items-center text-xs text-white space-y-2 md:space-y-0 md:space-x-4 drop-shadow-lg">
        <p class="md:text-left">
            DATA, IF NOT PROPERLY MANAGED, CAN BE A BURDEN. IF IT'S PROPERLY MANAGED, IT'S AN ASSET
        </p>
        <p class="md:text-right">
            Designed By : CP-3737
        </p>
    </div>
</body>
</html>

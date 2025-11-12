<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">

        {{-- 
            Background diubah:
            - Hapus bg-gray-100
            - Tambahkan bg-cover bg-center
            - Gunakan gambar seoul.jpg dari public/images
        --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/seoul.jpg') }}'); background-size: cover; background-position: center;">
            
            {{-- Logo dihapus agar tampilan seperti contoh --}}
            
            {{-- 
                Kotak form login (card):
                - Tambah padding besar (px-8 py-10)
                - Bayangan lembut (shadow-lg)
                - Sudut membulat (rounded-2xl)
            --}}
            <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-lg overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>

            {{-- 
                Footer teks kecil di bawah form:
                - Warna teks dibuat abu terang agar kontras di atas gambar
            --}}
            <div class="w-full sm:max-w-md text-center mt-6 px-6">
                <p class="text-xs text-gray-200">
                </p>
            </div>
        </div>
    </body>
</html>

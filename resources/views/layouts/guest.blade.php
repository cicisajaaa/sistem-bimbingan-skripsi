<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bimbingan Skripsi') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[linear-gradient(135deg,#f8fafc_0%,#f1f5f9_45%,#eef2ff_100%)]">
        <div class="min-h-screen flex items-center justify-center px-4 py-8">
            <div class="w-full max-w-5xl overflow-hidden rounded-[28px] bg-white shadow-[0_24px_60px_rgba(15,23,42,0.18)]">
                <div class="grid min-h-[680px] lg:grid-cols-2">

                    <!-- LEFT -->
                    <div class="relative hidden bg-[#f8f7fc] lg:flex lg:flex-col lg:justify-between p-10">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600 font-bold">
                                B
                            </div>
                            <div>
                                <p class="text-lg font-bold text-slate-900">Bimbingan Skripsi</p>
                                <p class="text-sm text-slate-500">Sistem pengajuan jadwal bimbingan</p>
                            </div>
                        </div>

                        <div class="flex flex-1 items-center justify-center">
                            <img
                                src="{{ asset('images/login-illustration.jpg') }}"
                                alt="Ilustrasi Bimbingan Skripsi"
                                class="max-h-[360px] w-auto object-contain"
                            >
                        </div>

                        <div class="text-sm text-slate-400">
                            <span>&copy; {{ date('Y') }} Bimbingan Skripsi. All rights reserved.</span>
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="flex items-center bg-white px-8 py-10 sm:px-12">
                        <div class="w-full max-w-md">
                            {{ $slot }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </body>
</html>
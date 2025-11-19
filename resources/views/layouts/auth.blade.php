<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'FutureStepJobs') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes float {
            0%, 100% {
                transform: rotate(-10deg) scale(1.0);
            }
            25% {
                transform: rotate(-5deg) scale(1.1);
            }
            50% {
                transform: rotate(10deg) scale(1.15);
            }
            75% {
                transform: rotate(5deg) scale(1.1);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="font-popins text-white overflow-x-hidden overflow-y-hidden bg-[#151515] flex justify-center items-center min-h-screen">
    <div class="flex w-full h-screen">
        <div class="w-1/2 flex justify-center items-center">
            <main>
                {{ $slot }}
            </main>
        </div>
        <div class="w-1/2 relative flex justify-center items-center">
            <img src="{{ asset('Images/maxim-landolfi-u1Lj-eIqB2s-unsplash-Photoroom.png') }}" alt="Animated Image" class="absolute animate-float w-full h-full object-contain">
        </div>
    </div>
</body>
</html>

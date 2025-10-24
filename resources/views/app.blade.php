<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- FOUC prevention: Apply theme before page renders --}}
    <script>
        (function() {
            // Get appearance from cookie or localStorage
            const getCookie = (name) => {
                const value = `; ${document.cookie}`;
                const parts = value.split(`; ${name}=`);
                if (parts.length === 2) return parts.pop().split(';').shift();
            };

            const appearance = getCookie('appearance') || localStorage.getItem('appearance') || 'system';

            if (appearance === 'dark' || (appearance === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    {{-- Inline style to set the HTML background color based on our theme in app.css --}}
    <style>
        html {
            background-color: oklch(1 0 0);
        }
        html.dark {
            background-color: oklch(0.145 0 0);
        }
    </style>

    {{-- Dynamic color scheme from database settings --}}
    @php
        try {
            $appSettings = \App\Models\AppSetting::get();
        } catch (\Exception $e) {
            // Fallback if settings table doesn't exist yet
            $appSettings = null;
        }
    @endphp

    @if($appSettings)
    <style>
        :root {
            --primary: {{ $appSettings->primary_color }};
            --secondary: {{ $appSettings->secondary_color }};
        }
    </style>
    @endif

    <title inertia>{{ config('app.name', 'Laravel') }}</title>
    <!-- <link rel="stylesheet" href="https://online-booking-system-nkey.onrender.com/build/assets/app-BSpGZ5MG.css">
     <script src="https://online-booking-system-nkey.onrender.com/build/assets/app-ZiAdcm4c.js" defer></script>-->

    {{-- Preconnect to external domains for faster resource loading --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.bunny.net">

    {{-- Preload critical font with optimal settings --}}
    <link rel="preload" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap"></noscript>

    @routes
    @vite(['resources/js/app.ts'])
    @inertiaHead
</head>
<body class="font-sans antialiased ">
@inertia
</body>
</html>

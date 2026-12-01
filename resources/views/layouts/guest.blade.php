<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Prospección Ejecutiva') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100">

    <div class="min-h-screen flex flex-col items-center justify-center px-4">

        <!-- Logo -->
        <div class="mb-6">

            <a href="/">
                <img
                    src="{{ asset('imagenes/Bluerity Logo Transparente-Marca.png') }}"
                    alt="Prospección Ejecutiva"
                    class="w-32 h-auto mx-auto">
            </a>

        </div>

        <!-- Título -->
        <div class="text-center mb-8">

            <h1 class="text-4xl font-bold text-slate-800">
                Prospección Ejecutiva
            </h1>

            <p class="mt-2 text-slate-500">
                Sistema de Gestión de Consultorías y Auditorías de Ciberseguridad
            </p>

        </div>

        <!-- Card -->
        <div
            class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200 p-8">

            {{ $slot }}

        </div>

        <!-- Footer -->
        <div class="mt-8 text-sm text-slate-500 text-center">

            © {{ date('Y') }} Prospección Ejecutiva

            <br>

            Powered by Laravel {{ app()->version() }}

        </div>

    </div>

</body>

</html>
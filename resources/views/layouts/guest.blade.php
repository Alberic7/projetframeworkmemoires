<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Mémoires ENEAM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col items-center pt-8 sm:pt-16">
        <a href="{{ route('catalogue.index') }}" class="text-center">
            <span class="block text-2xl font-bold text-indigo-700">ENEAM</span>
            <span class="block text-sm text-gray-600">Bibliothèque numérique des mémoires</span>
        </a>

        <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md sm:rounded-lg">
            <x-alerte />
            {{ $slot }}
        </div>
    </div>
</body>
</html>
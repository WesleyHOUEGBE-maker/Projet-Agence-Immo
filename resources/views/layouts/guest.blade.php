<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Nom de notre application --}}
    <title>{{ config('app.name', 'WesleyImmo') }}</title>

    {{-- Police d'écriture --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Fichiers CSS et JavaScript de Laravel --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800">

    {{-- Fond général de la page --}}
    <div class="min-h-screen flex flex-col items-center justify-center
                bg-slate-100 px-4 py-10">

        {{-- En-tête avec notre identité --}}
        <div class="text-center mb-6">

            {{-- Logo provisoire WesleyImmo --}}
            <a href="/" class="inline-flex items-center justify-center
                              w-16 h-16 rounded-2xl bg-blue-600
                              text-white text-3xl font-bold shadow-lg">
                W
            </a>

            <h1 class="text-2xl font-bold text-slate-800 mt-3">
                WesleyImmo
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Votre partenaire immobilier
            </p>

        </div>

        {{-- Carte contenant le formulaire --}}
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl
                    px-6 py-8 sm:px-8">

            {{-- Contenu transmis par les différentes pages --}}
            {{ $slot }}

        </div>

        {{-- Pied de page --}}
        <p class="text-xs text-slate-400 mt-6 text-center">
            © {{ date('Y') }} WesleyImmo. Tous droits réservés.
        </p>

    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SkillLink Campus') }}</title>

        <!-- Fonts: Barlow (body) + Barlow Condensed (headings) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-ink font-sans text-cream antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="w-full sm:max-w-md">
                <a href="/" class="mb-8 flex items-center justify-center gap-3">
                    <x-application-logo class="h-10 w-10 text-accent" />
                    <span class="font-display text-2xl font-bold uppercase tracking-[0.2em] text-cream">SkillLink</span>
                </a>

                <div class="rounded-2xl border border-sage/15 bg-panel px-6 py-8 shadow-2xl shadow-black/40 sm:px-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs uppercase tracking-[0.3em] text-sage/70">
                    Find help. Study together. Learn better.
                </p>
            </div>
        </div>
    </body>
</html>

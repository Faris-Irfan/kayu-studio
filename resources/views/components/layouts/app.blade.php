<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
        <div class="mx-auto max-w-5xl px-4 py-8">
            <div class="mb-6 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">← Kembali ke kedai</a>
                <span class="text-sm text-slate-500">{{ auth()->user()?->name }}</span>
            </div>

            <main class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                {{ $slot }}
            </main>
        </div>

        @livewireScripts
    </body>
</html>

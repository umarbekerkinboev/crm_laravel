<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <script>
            (() => {
                const storedTheme = localStorage.getItem('theme');
                const theme = storedTheme === 'dark' || storedTheme === 'light'
                    ? storedTheme
                    : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

                document.documentElement.classList.toggle('dark', theme === 'dark');
                document.documentElement.dataset.theme = theme;
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full font-sans antialiased">
        <div class="min-h-screen bg-gray-100 px-4 py-6 transition-colors duration-200 dark:bg-neutral-950 sm:px-6">
            <div class="mx-auto flex max-w-md justify-end">
                <button
                    type="button"
                    x-data="{ darkMode: document.documentElement.classList.contains('dark') }"
                    x-init="window.addEventListener('theme-changed', event => darkMode = event.detail === 'dark')"
                    @click="window.toggleTheme()"
                    class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
                >
                    <span x-text="darkMode ? 'Light mode' : 'Dark mode'"></span>
                </button>
            </div>

            <div class="mt-6 flex flex-col items-center justify-center sm:mt-8">
                <a href="/">
                    <x-application-logo class="h-20 w-20 fill-current text-gray-500 transition-colors dark:text-neutral-300" />
                </a>
            </div>

            <div class="mx-auto mt-6 w-full max-w-md overflow-hidden rounded-2xl bg-white px-6 py-6 shadow-md transition-colors duration-200 dark:bg-neutral-900 dark:shadow-none dark:ring-1 dark:ring-neutral-800 sm:px-8">
                <div class="text-gray-900 dark:text-neutral-100">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'FreshWash') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Plus_Jakarta_Sans'] text-gray-900 antialiased bg-blue-50 dark:bg-gray-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-6 flex flex-col items-center">
                <a href="/" class="p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-200">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </a>
                <h1 class="mt-4 text-2xl font-bold text-slate-800 dark:text-white uppercase tracking-wider">FreshWash</h1>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-10 bg-white dark:bg-gray-800 shadow-xl shadow-blue-100/50 overflow-hidden sm:rounded-3xl border border-blue-100 dark:border-gray-700">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
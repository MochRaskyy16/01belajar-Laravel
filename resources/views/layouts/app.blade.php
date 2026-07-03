<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @fonts
    @php
        $hasVite = file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'));
    @endphp
    @if ($hasVite)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        <script defer src="{{ asset('js/app.js') }}"></script>
    @endif
    @stack('scripts-head')
</head>
<body class="bg-bg text-primary font-sans antialiased min-h-screen">
    <div class="min-h-screen flex flex-col">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>

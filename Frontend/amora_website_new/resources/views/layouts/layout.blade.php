<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Amora')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Tailwind / CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="bg-gray-950 text-white">

    {{-- GLOBAL WRAPPER --}}
    <div id="app">
        @yield('body')
    </div>

    {{-- JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('icon/hand.png') }}">
    <title>
        @yield('title')
    </title>
    @include('includes.style-src')
    @yield('styles')
    @include('config')
</head>
<body class="min-h-screen bg-gray-50 p-4 md:p-8">
    @yield('main-section')
    @yield('scripts')
    @include('includes.script-src')
</body>
</html>
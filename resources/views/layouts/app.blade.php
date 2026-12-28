<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'مواد بناء مستعملة في غزة') | تدوير</title>
    <link rel="preload" href="{{ asset('fonts/alexandria.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/tadweer.css') }}">
</head>
<body>
    <a class="skip" href="#main">انتقل إلى المحتوى</a>
    @include('partials.header')
    <main id="main">@yield('content')</main>
    @include('partials.footer')
    <script src="{{ asset('js/tadweer.js') }}" defer></script>
    @stack('scripts')
</body>
</html>

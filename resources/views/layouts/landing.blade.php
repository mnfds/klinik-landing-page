<!DOCTYPE html>
<html lang="id">
<head>
    @php
        $seoTitle       = $title ?? config('app.name', 'Klinik Dokter L');
        $seoDescription = $metaDescription ?? 'Klinik Dokter L, layanan kecantikan dan kesehatan. Booking mudah via WhatsApp.';
        $seoImage       = $ogImage ?? asset('images/logo-no-text.png');
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    @if (!empty($metaKeywords))
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name', 'Klinik Dokter L') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <link rel="icon" type="image/png" href="{{ asset('images/logo-no-text.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-no-text.png') }}">
    <style>
    /* Chrome, Edge, Safari */
    body::-webkit-scrollbar {
        width: 10px;
    }
    body::-webkit-scrollbar-track {
        background: transparent;
        border-radius: 20px;
    }
    body::-webkit-scrollbar-thumb {
        background: #1B5D36;
        border-radius: 20px;
    }

    body::-webkit-scrollbar-thumb:hover {
        background: #1B5D36;
    }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-ivory text-charcoal">
    @include('partials.landing.navbar')

    <main>
        {{ $slot }}
    </main>

    @include('partials.landing.divider')
    @include('partials.landing.footer')
    @include('partials.landing.whatsapp-button')
    @livewireScripts
</body>
</html>
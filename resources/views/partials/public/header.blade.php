<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('app.home.title')) | {{ config('app.name', 'Laravel') }}</title>
    <meta name="description" content="@yield('description', __('app.meta.description'))">
    <meta name="keywords" content="@yield('keywords', __('app.meta.keywords'))">
    @if (! empty($canonicalUrl) || \Illuminate\Support\Facades\View::hasSection('canonical'))
        <link rel="canonical" href="@yield('canonical', $canonicalUrl)">
    @endif
    @if (! empty($canonicalUrl))
        @foreach ($alternateUrls as $localeCode => $alternateUrl)
            <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ $alternateUrl }}">
        @endforeach
        @if (isset($alternateUrls[$defaultLocale]))
            <link rel="alternate" hreflang="x-default" href="{{ $alternateUrls[$defaultLocale] }}">
        @endif
    @endif
    <meta property="og:type" content="@yield('og:type', 'website')">
    @if (! empty($canonicalUrl) || \Illuminate\Support\Facades\View::hasSection('canonical'))
        <meta property="og:url" content="@yield('canonical', $canonicalUrl)">
    @endif
    <meta property="og:title" content="@yield('og:title', config('app.name', 'Laravel'))">
    <meta property="og:description" content="@yield('og:description', __('app.meta.description'))">
    <meta property="og:locale" content="{{ $ogLocale }}">
    @foreach ($ogAlternateLocales as $ogAlternateLocale)
        <meta property="og:locale:alternate" content="{{ $ogAlternateLocale }}">
    @endforeach
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/general.css') }}?v={{ file_exists(public_path('assets/css/general.css')) ? filemtime(public_path('assets/css/general.css')) : config('app.asset_version', '1') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
</head>
<body class="relative">

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title", __('app.home.title')) | {{ config('app.name', 'Laravel') }}</title>
    <meta name="description" content="@yield('description', __('app.meta.description'))">
    <meta name="keywords" content="@yield('keywords', __('app.meta.keywords'))">
    <meta property="og:title" content="@yield('title', config('app.name', 'Laravel'))">
    <meta property="og:description" content="@yield('description', __('app.meta.description'))">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/general.css') }}?v={{ file_exists(public_path('assets/css/general.css')) ? filemtime(public_path('assets/css/general.css')) : config('app.asset_version', '1') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
</head>
<body >
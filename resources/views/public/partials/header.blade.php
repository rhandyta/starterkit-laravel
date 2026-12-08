<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title") | {{ config('app.name', 'Laravel') }}</title>
    <meta name="description" content="@yield('description', 'Deskripsi default aplikasi Anda.')">
    <meta name="keywords" content="@yield('keywords', 'laravel, starter kit, aplikasi')">
    <meta property="og:title" content="@yield('title', config('app.name', 'Laravel'))">
    <meta property="og:description" content="@yield('description', 'Deskripsi default aplikasi Anda.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
</head>
<body >
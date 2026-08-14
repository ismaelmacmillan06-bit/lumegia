<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B2A6B">

    <title>@yield('title', 'LUMEGIA Soluciones Financieras · Mejoravit y apoyo por desempleo Afore')</title>
    <meta name="description" content="@yield('description', 'LUMEGIA Soluciones Financieras te asesora para tramitar tu crédito Mejoravit de Infonavit y tu apoyo por desempleo de la Afore. Trámites seguros, claros y acompañados.')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_MX">
    <meta property="og:site_name" content="LUMEGIA Soluciones Financieras">
    <meta property="og:title" content="@yield('title', 'LUMEGIA Soluciones Financieras')">
    <meta property="og:description" content="@yield('description', 'Asesoría para tu crédito Mejoravit de Infonavit y tu apoyo por desempleo de la Afore.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('lumegialogo.png') }}">

    <link rel="icon" href="{{ asset('lumegialogo.png') }}" type="image/png">

    {{-- Google Fonts: Montserrat (títulos) y Source Sans 3 (cuerpo) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-navy-900 antialiased bg-white">
    @yield('content')

    <x-whatsapp-flotante />
</body>
</html>

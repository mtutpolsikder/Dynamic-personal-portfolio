<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ setting('site_direction', 'ltr') }}">
<head>
    <meta charset="UTF-8">
    <title>{{ setting('site_title', 'Utpol Sikder Portfolio') }}</title>
    <meta name="description" content="{{ setting('meta_description', 'Personal portfolio of Utpol Sikder') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Theme, CSS, Animations, etc. -->
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    @if(setting('dark_mode', false))<link rel="stylesheet" href="{{ asset('assets/css/dark.css') }}">@endif
    <!-- SEO, OG tags, ... -->
</head>
<body class="{{ setting('theme_color', 'theme-blue') }} {{ setting('dark_mode', false) ? 'dark' : '' }}">
    <div id="app">
        @yield('content')
    </div>
    <!-- Scroll/animation scripts, Crisp/Whatsapp/chat, etc. -->
    @if(setting('crisp_enabled', false))
        <!-- Crisp Chat Script Stub -->
    @endif
    @if(setting('whatsapp_enabled', false))
        <!-- WhatsApp Chat Script Stub -->
    @endif
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
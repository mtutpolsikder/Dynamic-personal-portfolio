<title>@yield('title', config('portfolio.name'))</title>
<meta name="description" content="@yield('meta_description', config('portfolio.profession'))">
<meta name="keywords" content="@yield('meta_keywords', 'portfolio, ai, digital marketing, cybersecurity')">
<meta property="og:title" content="@yield('title', config('portfolio.name'))" />
<meta property="og:description" content="@yield('meta_description', config('portfolio.profession'))" />
<meta property="og:image" content="@yield('og_image', asset('assets/img/og-image.png'))" />
<!-- Google Analytics -->
@if(setting('ga_id'))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('ga_id') }}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '{{ setting('ga_id') }}');
</script>
@endif

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#1a1f1e">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<title>@yield('title', config('imobplus.name'))</title>
<meta name="description" content="@yield('meta_description', config('imobplus.name').' — plataforma SaaS para gestão imobiliária, CRM e site público.')">
@stack('meta')
@include('layouts.partials.favicons')
@vite(['resources/css/app.css', 'resources/js/app.js'])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="/favicon.ico?v=1">
<title>@yield('title', __('Ψηφιακός Χάρτης του Πόντου'))</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="/vendor/leaflet/leaflet.css">
<link rel="stylesheet" href="/css/app.css">
@stack('head')
</head>
<body class="@yield('body-class')">
<header class="top">
  <a class="brand" href="{{ route('map') }}">🗺️ <span>{{ __('Ψηφιακός Χάρτης του Πόντου') }}</span></a>
  <nav>
    @auth
      @if(auth()->user()->canContribute())<a href="{{ route('admin.records.index') }}">{{ __('Back office') }}</a>@endif
      <form method="post" action="{{ route('logout') }}" class="inline">@csrf<button class="link">{{ __('Έξοδος') }}</button></form>
    @else
      <a href="{{ route('login') }}">{{ __('Σύνδεση') }}</a>
      <a href="{{ route('register') }}">{{ __('Εγγραφή') }}</a>
    @endauth
    @foreach(config('pontos.locales') as $code => $name)
      @if($code !== app()->getLocale())<a href="{{ route('lang', $code) }}" title="{{ $name }}">{{ strtoupper($code) }}</a>@endif
    @endforeach
  </nav>
</header>
@if(session('ok'))<div class="flash ok">{{ session('ok') }}</div>@endif
@yield('content')
@if(! trim($__env->yieldContent('no-footer')))
<footer class="foot"><a href="{{ route('privacy') }}">{{ __('Απόρρητο') }}</a> · <a href="/api/v1/records.csv">CSV</a> · <a href="/api/v1/records">GeoJSON</a></footer>
@endif
@stack('scripts')
</body>
</html>

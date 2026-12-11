<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Esma Demir | Gayrimenkul Danışmanı')</title>
    <meta name="description" content="@yield('description', 'Esma Demir ile satılık ve kiralık gayrimenkulde güvenilir, şeffaf ve kişiye özel danışmanlık.')">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="key-cursor" id="keyCursor" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="7.5" cy="15.5" r="4.5"/>
            <path d="M10.7 12.3 21 2M16 7l3 3M18.5 4.5l2 2"/>
        </svg>
    </div>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/main.js') }}" defer></script>
</body>
</html>
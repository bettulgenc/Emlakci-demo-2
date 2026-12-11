<header class="site-header" id="siteHeader">
    <nav class="navbar container" aria-label="Ana menü">
        <a href="{{ route('home') }}" class="logo" aria-label="Esma Demir, Anasayfa">
            <span class="logo-name">Esma <em>Demir</em></span>
            <span class="logo-sub">Gayrimenkul Danışmanı</span>
        </a>

        <button class="nav-toggle" id="navToggle" type="button"
                aria-label="Menüyü aç veya kapat" aria-expanded="false" aria-controls="navMenu">
            <span></span><span></span><span></span>
        </button>

        <ul class="nav-menu" id="navMenu">
            <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Anasayfa</a></li>
            <li><a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Hakkımda</a></li>
            <li><a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Hizmetlerim</a></li>
            <li><a href="{{ route('contact') }}" class="nav-btn">İletişim</a></li>
        </ul>
    </nav>
</header>
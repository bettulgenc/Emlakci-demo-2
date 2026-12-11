<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a href="{{ route('home') }}" class="logo footer-logo">
                <span class="logo-name">Esma <em>Demir</em></span>
                <span class="logo-sub">Gayrimenkul Danışmanı</span>
            </a>
            <p>Hayalinizdeki eve giden yolda şeffaf, güvenilir ve kişiye özel gayrimenkul danışmanlığı.</p>
        </div>

        <div>
            <h3>Sayfalar</h3>
            <ul>
                <li><a href="{{ route('home') }}">Anasayfa</a></li>
                <li><a href="{{ route('about') }}">Hakkımda</a></li>
                <li><a href="{{ route('services') }}">Hizmetlerim</a></li>
                <li><a href="{{ route('contact') }}">İletişim</a></li>
            </ul>
        </div>

        <div>
            <h3>İletişim</h3>
            <ul>
                <li><a href="tel:+905000000000">0 (500) 000 00 00</a></li>
                <li><a href="mailto:info@esmademir.com">info@esmademir.com</a></li>
                <li>Örnek Mah. Örnek Cad. No: 1, İstanbul</li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>© {{ date('Y') }} Esma Demir. Tüm hakları saklıdır.</p>
        </div>
    </div>
</footer>
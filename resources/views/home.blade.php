@extends('layouts.app')

@section('title', 'Esma Demir | Gayrimenkul Danışmanı')

@php
    $services = [
        ['no' => '01', 'title' => 'Satılık Danışmanlığı', 'text' => 'Mülkünüzü doğru fiyatla, doğru alıcıyla buluşturuyor, süreci baştan sona yönetiyorum.'],
        ['no' => '02', 'title' => 'Kiralık Danışmanlığı', 'text' => 'Ev sahibi ve kiracı için güvenli, hızlı ve sorunsuz kiralama süreci sağlıyorum.'],
        ['no' => '03', 'title' => 'Değerleme', 'text' => 'Bölge analizi ve güncel piyasa verileriyle mülkünüzün gerçek değerini belirliyorum.'],
        ['no' => '04', 'title' => 'Yatırım Danışmanlığı', 'text' => 'Bütçenize ve hedeflerinize uygun, getirisi yüksek gayrimenkul seçeneklerini sunuyorum.'],
    ];

    $listings = [
        ['no' => 1, 'type' => 'Satılık', 'title' => 'Deniz Manzaralı 3+1 Daire', 'place' => 'Kadıköy, İstanbul', 'price' => '8.450.000 ₺', 'info' => '3+1 · 135 m² · 4. Kat'],
        ['no' => 2, 'type' => 'Kiralık', 'title' => 'Merkezi Konumda 2+1 Daire', 'place' => 'Şişli, İstanbul', 'price' => '38.000 ₺ / ay', 'info' => '2+1 · 95 m² · 2. Kat'],
        ['no' => 3, 'type' => 'Satılık', 'title' => 'Bahçeli Müstakil Villa', 'place' => 'Beykoz, İstanbul', 'price' => '14.900.000 ₺', 'info' => '5+2 · 280 m² · 2 Katlı'],
        ['no' => 4, 'type' => 'Satılık', 'title' => 'Yeni Binada 1+1 Daire', 'place' => 'Ataşehir, İstanbul', 'price' => '3.250.000 ₺', 'info' => '1+1 · 62 m² · 7. Kat'],
        ['no' => 5, 'type' => 'Kiralık', 'title' => 'Site İçinde 3+1 Daire', 'place' => 'Maltepe, İstanbul', 'price' => '45.000 ₺ / ay', 'info' => '3+1 · 140 m² · 3. Kat'],
        ['no' => 6, 'type' => 'Satılık', 'title' => 'Teraslı Dubleks Daire', 'place' => 'Üsküdar, İstanbul', 'price' => '9.800.000 ₺', 'info' => '4+1 · 190 m² · Dubleks'],
    ];

    $faqs = [
        ['q' => 'Mülkümü satmak için nereden başlamalıyım?', 'a' => 'Önce bir görüşme planlıyoruz. Mülkünüzü inceleyip bölgedeki güncel verilerle gerçekçi bir satış fiyatı belirliyor, ardından tanıtım ve görüşme sürecini birlikte yürütüyoruz.'],
        ['q' => 'Danışmanlık hizmeti için ücret alıyor musunuz?', 'a' => 'İlk görüşme ve değerleme konuşması ücretsizdir. Hizmet bedeli, işlem tamamlandığında ve önceden netleştirdiğimiz şekilde alınır.'],
        ['q' => 'Ev fiyatını nasıl belirliyorsunuz?', 'a' => 'Bölgedeki benzer mülklerin satış verilerini, binanın yaşını, konumunu ve mülkün özelliklerini birlikte değerlendirerek fiyat aralığı çıkarıyorum.'],
        ['q' => 'Satış veya kiralama süreci ne kadar sürer?', 'a' => 'Süre; konuma, fiyata ve piyasa durumuna göre değişir. Doğru fiyatlandırılmış mülkler genellikle çok daha hızlı sonuçlanır. Başlangıçta size gerçekçi bir takvim paylaşıyorum.'],
        ['q' => 'Tapu ve evrak işlemlerinde destek veriyor musunuz?', 'a' => 'Evet. Gerekli belgelerin hazırlanmasından tapu devrine kadar tüm adımlarda yanınızda olup süreci takip ediyorum.'],
        ['q' => 'Randevu için nasıl iletişime geçebilirim?', 'a' => 'İletişim sayfasındaki form, telefon veya e-posta ile bana ulaşabilirsiniz. Genellikle aynı gün içinde dönüş yapıyorum.'],
    ];
@endphp

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <span class="eyebrow">Gayrimenkul Danışmanı</span>
        <h1>Hayalinizdeki eve giden yol, güvenle başlar</h1>
        <p>Ben Esma Demir. Satılık ve kiralık gayrimenkulde, size özel ve şeffaf bir danışmanlık sunuyorum.</p>
        <a href="{{ route('contact') }}" class="btn">Bizimle iletişime geçin</a>
    </div>
</section>

{{-- TANIŞMA --}}
<section class="intro">
    <div class="container intro-grid">
        <div class="intro-photo reveal">
            <img src="{{ asset('images/esma-demir.jpg') }}" alt="Gayrimenkul danışmanı Esma Demir" loading="lazy">
        </div>
        <div class="intro-text reveal">
            <span class="eyebrow">Ben Kimim</span>
            <h2>Merhaba, ben Esma Demir</h2>
            <p>Ev almak veya satmak hayatınızın en önemli kararlarından biri. Bu süreçte karşınızda büyük bir şirket değil, sizi tanıyan ve ihtiyacınızı dinleyen tek bir kişi olmasını istiyorum.</p>
            <p>Her müşterimle birebir ilgileniyor, doğru bilgiyi açıkça paylaşıyor ve sürecin her adımında yanınızda oluyorum.</p>
            <a href="{{ route('about') }}" class="btn btn-outline">Daha fazlasını öğrenin</a>
        </div>
    </div>
</section>

{{-- HİZMETLER --}}
<section class="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Hizmetlerim</span>
            <h2>Size nasıl yardımcı olabilirim?</h2>
            <p>İhtiyacınıza göre, baştan sona tek elden danışmanlık.</p>
        </div>

        <div class="services-grid">
            @foreach ($services as $service)
                <article class="service-card reveal">
                    <span class="service-no">{{ $service['no'] }}</span>
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- İLANLAR --}}
<section class="listings">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Portföy</span>
            <h2>Öne çıkan ilanlar</h2>
            <p>Aradığınız fiyatta, aradığınız tarzda evler.</p>
        </div>

        <div class="listing-grid">
            @foreach ($listings as $item)
                <article class="listing-card reveal">
                    <div class="listing-img ev-{{ $item['no'] }}">
                        <span class="listing-badge">{{ $item['type'] }}</span>
                    </div>
                    <div class="listing-body">
                        <h3>{{ $item['title'] }}</h3>
                        <p class="listing-place">{{ $item['place'] }}</p>
                        <p class="listing-info">{{ $item['info'] }}</p>
                        <p class="listing-price">{{ $item['price'] }}</p>
                        <a href="#" class="btn btn-block">İlanın detaylarını gör</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="center reveal">
            <a href="#" class="btn btn-outline">Daha fazlasını gör</a>
        </div>
    </div>
</section>

{{-- SSS --}}
<section class="faq">
    <div class="container faq-grid">
        <div class="faq-intro reveal">
            <h2>Sıkça sorulan sorular</h2>
            <p>Aklınıza takılan bir şey mi var? En çok sorulan soruları sizin için yanıtladık.</p>
        </div>

        <div class="faq-list">
            @foreach ($faqs as $faq)
                <div class="faq-item reveal">
                    <button class="faq-question" type="button" aria-expanded="false">
                        <span>{{ $faq['q'] }}</span>
                        <svg class="faq-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="10" rx="2.5" fill="currentColor"/>
                            <path class="shackle" d="M8 11V8a4 4 0 0 1 8 0v3"/>
                            <circle cx="12" cy="15.5" r="1.3" fill="#FFF6EE" stroke="none"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <div><p>{{ $faq['a'] }}</p></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
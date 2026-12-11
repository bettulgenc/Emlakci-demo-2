@extends('layouts.app')

@section('title', 'İletişim | Esma Demir')
@section('description', 'Esma Demir ile iletişime geçin. Satılık, kiralık ve değerleme danışmanlığı için telefon, e-posta veya mesaj formuyla bana ulaşabilirsiniz.')

@section('content')

{{-- ÜST BÖLÜM --}}
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">İletişim</span>
        <h1>Birlikte konuşalım</h1>
        <p class="page-lead">Satmak, kiralamak veya yatırım yapmak istiyorsanız, bana dilediğiniz yoldan ulaşabilirsiniz.</p>
        <span class="draw-line"></span>
    </div>
</section>

{{-- İLETİŞİM BİLGİLERİ --}}
<section class="services">
    <div class="container">
        <div class="services-grid">

            <article class="service-card reveal">
                <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>
                </svg>
                <h3>Telefon</h3>
                <p><a href="tel:+905000000000">0 (500) 000 00 00</a></p>
            </article>

            <article class="service-card reveal">
                <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="m22 7-10 6L2 7"/>
                </svg>
                <h3>E-posta</h3>
                <p><a href="mailto:info@esmademir.com">info@esmademir.com</a></p>
            </article>

            <article class="service-card reveal">
                <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <h3>Adres</h3>
                <p>Örnek Mah. Örnek Cad. No: 1<br>Kadıköy / İstanbul</p>
            </article>

            <article class="service-card reveal">
                <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
                <h3>Çalışma Saatleri</h3>
                <p>Pazartesi - Cumartesi<br>09:00 - 19:00<br>Pazar: Randevu ile</p>
            </article>

        </div>
    </div>
</section>

{{-- FORM VE HARİTA --}}
<section class="contact">
    <div class="container contact-grid">

        <div class="contact-form-wrap reveal">
            <span class="eyebrow">Mesaj Gönderin</span>
            <h2>Size nasıl yardımcı olabilirim?</h2>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">Lütfen formdaki hataları düzeltip tekrar deneyin.</div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" class="contact-form">
                @csrf

                {{-- Spam botları için gizli alan --}}
                <div class="field-hp" aria-hidden="true">
                    <label>Web sitesi <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="name">Ad Soyad</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="80" autocomplete="name" required>
                        @error('name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="email">E-posta</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="120" autocomplete="email" required>
                        @error('email') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="phone">Telefon (isteğe bağlı)</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="25" autocomplete="tel">
                        @error('phone') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label for="subject">Konu</label>
                        <select id="subject" name="subject" required>
                            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Bir konu seçin</option>
                            <option value="satilik" {{ old('subject') === 'satilik' ? 'selected' : '' }}>Satılık danışmanlığı</option>
                            <option value="kiralik" {{ old('subject') === 'kiralik' ? 'selected' : '' }}>Kiralık danışmanlığı</option>
                            <option value="degerleme" {{ old('subject') === 'degerleme' ? 'selected' : '' }}>Değerleme</option>
                            <option value="yatirim" {{ old('subject') === 'yatirim' ? 'selected' : '' }}>Yatırım danışmanlığı</option>
                            <option value="diger" {{ old('subject') === 'diger' ? 'selected' : '' }}>Diğer</option>
                        </select>
                        @error('subject') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="message">Mesajınız</label>
                    <textarea id="message" name="message" maxlength="2000" required>{{ old('message') }}</textarea>
                    @error('message') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn">Mesajı gönder</button>
            </form>
        </div>

        <div class="contact-map reveal">
            <div class="map-frame">
                <iframe
                    title="Esma Demir ofis konumu"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=29.00%2C40.97%2C29.06%2C41.01&amp;layer=mapnik&amp;marker=40.99%2C29.03"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <a href="https://www.openstreetmap.org/?mlat=40.99&amp;mlon=29.03#map=15/40.99/29.03" target="_blank" rel="noopener noreferrer" class="map-link">Daha büyük haritada aç</a>
        </div>

    </div>
</section>

@endsection
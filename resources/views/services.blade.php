@extends('layouts.app')

@section('title', 'Hizmetlerim | Esma Demir')
@section('description', 'Satılık ve kiralık danışmanlığı, değerleme ve yatırım danışmanlığı. Esma Demir ile gayrimenkulde baştan sona tek elden hizmet.')

@php
    $services = [
        [
            'id'    => 'satilik',
            'title' => 'Satılık Danışmanlığı',
            'text'  => 'Mülkünüzü doğru fiyatla, doğru alıcıyla buluşturuyorum. Hazırlıktan tapu devrine kadar tüm süreci sizin adınıza yönetiyorum.',
            'items' => [
                'Piyasa analizine dayalı fiyat belirleme',
                'Profesyonel fotoğraf ve ilan hazırlığı',
                'Alıcı görüşmeleri ve gösterimlerin organizasyonu',
                'Pazarlık ve sözleşme sürecinin yönetimi',
                'Tapu devrine kadar süreç takibi',
            ],
        ],
        [
            'id'    => 'kiralik',
            'title' => 'Kiralık Danışmanlığı',
            'text'  => 'Ev sahibi için güvenilir bir kiracı, kiracı için uygun bir ev bulmanızı sağlıyorum. Sözleşme ve teslim sürecinde yanınızda oluyorum.',
            'items' => [
                'Doğru kira bedelinin belirlenmesi',
                'Kiracı veya mülk araştırması',
                'Kira sözleşmesinin hazırlanması',
                'Depozito ve teslim tutanağı takibi',
            ],
        ],
        [
            'id'    => 'degerleme',
            'title' => 'Değerleme',
            'text'  => 'Mülkünüzün gerçek piyasa değerini bölge verileriyle belirliyorum. Satış, kiralama veya paylaşım kararlarında net bir fiyat aralığı sunuyorum.',
            'items' => [
                'Bölgedeki benzer mülklerin karşılaştırılması',
                'Konum, bina yaşı ve cephe etkilerinin değerlendirilmesi',
                'Fiyat aralığı ve tahmini satış süresi',
                'Değerlemenin yazılı özeti',
            ],
        ],
        [
            'id'    => 'yatirim',
            'title' => 'Yatırım Danışmanlığı',
            'text'  => 'Bütçenize ve hedeflerinize uygun, değer kazanma potansiyeli taşıyan gayrimenkulleri birlikte seçiyoruz.',
            'items' => [
                'Bütçe ve hedef analizi',
                'Bölge ve getiri karşılaştırması',
                'Uygun portföy seçeneklerinin sunulması',
                'Satın alma sürecinin yönetimi',
            ],
        ],
    ];

    $extras = [
        [
            'title' => 'Profesyonel Tanıtım',
            'text'  => 'Mülkünüz kaliteli fotoğraflar ve dikkat çekici bir ilan metniyle öne çıkarılır.',
            'icon'  => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
        ],
        [
            'title' => 'Evrak ve Tapu Takibi',
            'text'  => 'Gerekli belgeleri hazırlar, tapu işlemlerini baştan sona takip ederim.',
            'icon'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
        ],
        [
            'title' => 'Kredi Yönlendirme',
            'text'  => 'Konut kredisi sürecinde seçenekleri ve adımları sade bir dille anlatırım.',
            'icon'  => '<path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2 3 7h18z"/>',
        ],
        [
            'title' => 'Süreç Sonrası Destek',
            'text'  => 'İşlem tamamlandıktan sonra da sorularınız için ulaşılabilir olurum.',
            'icon'  => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        ],
    ];
@endphp

@section('content')

{{-- ÜST BÖLÜM --}}
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Hizmetlerim</span>
        <h1>Her adımda yanınızda</h1>
        <p class="page-lead">Satış, kiralama, değerleme ve yatırım: ihtiyacınıza göre baştan sona tek elden danışmanlık sunuyorum.</p>
        <span class="draw-line"></span>
    </div>
</section>

{{-- HİZMET DETAYLARI --}}
<section class="service-detail">
    <div class="container">
        @foreach ($services as $service)
            <article class="service-row reveal" id="{{ $service['id'] }}">
                <div class="service-row-head">
                    <span class="service-no">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <h2>{{ $service['title'] }}</h2>
                </div>

                <div class="service-row-body">
                    <p>{{ $service['text'] }}</p>

                    <ul class="check-list">
                        @foreach ($service['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>

                    <a href="{{ route('contact') }}" class="btn btn-outline">Bilgi alın</a>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- EK DESTEKLER --}}
<section class="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Ek Destekler</span>
            <h2>Her hizmetin yanında</h2>
            <p>Hangi hizmeti seçerseniz seçin, süreci kolaylaştıran bu destekler hep yanınızda.</p>
        </div>

        <div class="services-grid">
            @foreach ($extras as $extra)
                <article class="service-card reveal">
                    <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $extra['icon'] !!}</svg>
                    <h3>{{ $extra['title'] }}</h3>
                    <p>{{ $extra['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

@endsection
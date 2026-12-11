@extends('layouts.app')

@section('title', 'Hakkımda | Esma Demir')
@section('description', 'Esma Demir kimdir? Satılık ve kiralık gayrimenkulde şeffaf, güvenilir ve kişiye özel danışmanlık anlayışım ve çalışma şeklim.')

@php
    $values = [
        ['no' => '01', 'title' => 'Şeffaflık', 'text' => 'Fiyatı, süreci ve masrafları baştan açıkça paylaşırım. Sürprize yer bırakmam.'],
        ['no' => '02', 'title' => 'Güven', 'text' => 'Bilgilerinize ve mülkünüze özenle yaklaşır, verdiğim sözü tutarım.'],
        ['no' => '03', 'title' => 'Hız', 'text' => 'Taleplerinize hızlı dönüş yapar, süreci gereksiz yere uzatmam.'],
        ['no' => '04', 'title' => 'Kişiye Özel', 'text' => 'Her müşterinin ihtiyacı farklıdır. Çözümü bütçenize ve hedefinize göre kurarım.'],
    ];

    $steps = [
        ['title' => 'Tanışma ve ihtiyaç analizi', 'text' => 'İhtiyacınızı, bütçenizi ve beklentilerinizi dinleyerek yol haritasını birlikte belirliyoruz.'],
        ['title' => 'Değerleme ve planlama', 'text' => 'Güncel piyasa verileriyle fiyatı netleştiriyor, size özel bir strateji hazırlıyorum.'],
        ['title' => 'Tanıtım ve görüşmeler', 'text' => 'Mülkünüzü doğru kitleye ulaştırıyor, gösterim ve pazarlık sürecini sizin adınıza yönetiyorum.'],
        ['title' => 'Evrak ve teslim', 'text' => 'Tapu ve evrak işlemlerini takip ediyor, anahtar teslimine kadar yanınızda oluyorum.'],
    ];
@endphp

@section('content')

{{-- ÜST BÖLÜM --}}
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Hakkımda</span>
        <h1>Güvenin, şeffaflığın ve kişiye özel ilginin adresi</h1>
        <p class="page-lead">Gayrimenkulde büyük bir şirketin değil, sizi tanıyan ve dinleyen tek bir kişinin danışmanlığını sunuyorum.</p>
        <span class="draw-line"></span>
    </div>
</section>

{{-- BEN KİMİM --}}
<section class="intro">
    <div class="container intro-grid">
        <div class="intro-photo reveal">
            <img src="{{ asset('images/esma-demir.jpg') }}" alt="Gayrimenkul danışmanı Esma Demir" loading="lazy">
        </div>
        <div class="intro-text reveal">
            <span class="eyebrow">Ben Kimim</span>
            <h2>Merhaba, ben Esma Demir</h2>
            <p>Gayrimenkul danışmanı olarak, insanların hayatındaki en önemli kararlardan birinde onlara eşlik ediyorum. Bir ev; sadece metrekare ve fiyattan ibaret değil, yeni bir başlangıç, bir yatırım ya da yılların emeği demek.</p>
            <p>Bu yüzden her müşterimle birebir ilgileniyorum. Önce sizi dinliyor, ihtiyacınızı ve bütçenizi anlıyor, ardından size en uygun yolu açık ve sade bir dille anlatıyorum.</p>
            <p>Amacım yalnızca bir işlemi tamamlamak değil, süreç bittiğinde de "iyi ki birlikte çalışmışız" dedirtebilmek.</p>
            <p class="signature">Esma Demir</p>
            <a href="{{ route('contact') }}" class="btn">İletişime geçin</a>
        </div>
    </div>
</section>

{{-- DEĞERLER --}}
<section class="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Değerlerim</span>
            <h2>Çalışma ilkelerim</h2>
            <p>Her işte bana yol gösteren dört temel ilke.</p>
        </div>

        <div class="services-grid">
            @foreach ($values as $value)
                <article class="service-card reveal">
                    <span class="service-no">{{ $value['no'] }}</span>
                    <h3>{{ $value['title'] }}</h3>
                    <p>{{ $value['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ÇALIŞMA SÜRECİ --}}
<section class="process">
    <div class="container faq-grid">
        <div class="faq-intro reveal">
            <h2>Nasıl çalışıyorum?</h2>
            <p>İlk görüşmeden anahtar teslimine kadar süreç her adımda sizinle birlikte ilerler.</p>
        </div>

        <ol class="process-list">
            @foreach ($steps as $index => $step)
                <li class="process-item reveal">
                    <span class="process-no">{{ sprintf('%02d', $index + 1) }}</span>
                    <div>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

@endsection
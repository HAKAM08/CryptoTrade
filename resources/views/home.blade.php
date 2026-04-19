@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    body {
        background-color: #111827;
        color: #f3f4f6;
    }
    .hero {
        background: linear-gradient(to right, #0f172a, #1e293b);
        padding: 80px 20px;
        text-align: center;
    }
    .hero h1 {
        color: #facc15;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .hero p {
        font-size: 1.2rem;
        color: #cbd5e1;
        margin-bottom: 30px;
    }
    .btn-hero {
        background-color: #facc15;
        color: #111827;
        font-weight: bold;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
    }
    .section-title {
        color: #facc15;
        font-weight: 600;
        margin-top: 60px;
        margin-bottom: 30px;
    }
    .crypto-card {
        background-color: #1e293b;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        color: white;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
    }
    .crypto-card:hover {
        transform: scale(1.05);
    }
    .testimonials, .partners {
        background-color: #0f172a;
        padding: 60px 20px;
        border-radius: 12px;
    }
    .testimonial {
        background: #1f2937;
        padding: 20px;
        border-radius: 10px;
        font-style: italic;
        color: #94a3b8;
    }
    .partner-logo {
        width: 120px;
        filter: grayscale(100%);
        opacity: 0.8;
        transition: 0.3s;
    }
    .partner-logo:hover {
        filter: none;
        opacity: 1;
    }
</style>

<div class="hero">
    <h1 data-aos="fade-up">Bienvenue sur CryptoTrade</h1>
    <p data-aos="fade-up" data-aos-delay="200">Achetez, vendez et gérez vos cryptomonnaies en toute sécurité.</p>
    <a href="{{ route('register') }}" class="btn btn-hero" data-aos="zoom-in" data-aos-delay="400">Commencer maintenant</a>
</div>

<div class="container">
    <h2 class="section-title text-center" data-aos="fade-up">Nos Services</h2>
    <div class="row g-4" data-aos="fade-up" data-aos-delay="200">
        <div class="col-md-4">
            <div class="crypto-card">🔐 Sécurité de haut niveau</div>
        </div>
        <div class="col-md-4">
            <div class="crypto-card">📈 Suivi du marché en temps réel</div>
        </div>
        <div class="col-md-4">
            <div class="crypto-card">💼 Gestion de portefeuille simple</div>
        </div>
    </div>

    <h2 class="section-title text-center" data-aos="fade-up">Cryptos disponibles</h2>
    <div class="row g-4" data-aos="fade-up" data-aos-delay="300">
        @foreach($cryptos as $crypto)
            <div class="col-md-3">
                <div class="crypto-card">
                    <img src="{{ $crypto['image'] }}" alt="{{ $crypto['name'] }}" width="32">
                    <h5>{{ $crypto['name'] }} ({{ strtoupper($crypto['symbol']) }})</h5>
                    <p>${{ number_format($crypto['current_price'], 2) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="section-title text-center" data-aos="fade-up">Témoignages</h2>
    <div class="row g-3 testimonials" data-aos="fade-up" data-aos-delay="400">
        <div class="col-md-4">
            <div class="testimonial">"Une expérience exceptionnelle, tout est clair et rapide !" - Sarah M.</div>
        </div>
        <div class="col-md-4">
            <div class="testimonial">"Meilleur site pour trader les cryptos sans prise de tête." - Omar K.</div>
        </div>
        <div class="col-md-4">
            <div class="testimonial">"J’ai enfin trouvé un endroit sûr pour mes cryptos." - Karim T.</div>
        </div>
    </div>

    <h2 class="section-title text-center" data-aos="fade-up">Partenaires</h2>
    <div class="row justify-content-center align-items-center g-4 partners" data-aos="fade-up" data-aos-delay="500">
        <div class="col-auto">
            <img src="https://i.ibb.co/60HzD8zs/ethereum-eth-logo.png" alt="Binance" class="partner-logo">
        </div>
        <div class="col-auto">
            <img src="https://i.ibb.co/B57dcLyK/binance-coin-bnb-logo.png" alt="Ethereum" class="partner-logo">
        </div>
        <div class="col-auto">
            <img src="https://i.ibb.co/Xgf71F6/cardano-ada-logo.png" alt="Cardano" class="partner-logo">
        </div>
    </div>
</div>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
@endsection

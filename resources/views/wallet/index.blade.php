@extends('layouts.app')

@section('title', 'Mon portefeuille')

@section('content')
<style>
      body {
        background-color: #111827;
        color: #f3f4f6;
    }
    .wallet-card {
        background-color: #1f2937;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
        animation: fadeIn 0.6s ease;
    }
    .wallet-card h3 {
        color: #facc15;
        margin-bottom: 1.5rem;
    }
    .table th {
        color: #facc15;
        background-color: #111827;
    }
    .btn-sell {
        background-color: #f87171;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 6px;
        padding: 6px 12px;
        transition: 0.3s;
    }
    .btn-sell:hover {
        background-color: #ef4444;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container mt-4">
    <div class="wallet-card">
        <h3>📁 Mon portefeuille</h3>

        @if($wallets->isEmpty())
            <p class="text-muted">Vous ne possédez encore aucune cryptomonnaie.</p>
        @else
            <div class="table-responsive">
                <table class="table table-dark table-hover text-white align-middle">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Symbole</th>
                            <th>Quantité</th>
                            <th>Valeur actuelle (USD)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wallets as $wallet)
                            @php
                                $crypto = $cryptoPrices[$wallet->crypto_id] ?? null;
                                $price = $crypto['current_price'] ?? 0;
                                $symbol = strtoupper($crypto['symbol'] ?? '');
                                $name = $crypto['name'] ?? $wallet->crypto_id;
                                $totalValue = $wallet->quantity * $price;
                            @endphp
                            <tr>
                                <td>
                                    <img src="{{ $crypto['image'] ?? '' }}" width="24" class="me-2">
                                    {{ $name }}
                                </td>
                                <td>{{ $symbol }}</td>
                                <td>{{ number_format($wallet->quantity, 8) }}</td>
                                <td>${{ number_format($totalValue, 2) }}</td>
                                <td>
                                    <a href="{{ route('crypto.show', $wallet->crypto_id) }}" class="btn btn-sell">Vendre</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-3 text-center">
            <a href="{{ route('dashboard') }}" class="text-warning text-decoration-none">← Retour au tableau de bord</a>
        </div>
    </div>
</div>
<h4 class="mt-5 text-warning">📜 Historique des transactions</h4>

@if($transactions->isEmpty())
    <p class="text-muted">Aucune transaction trouvée.</p>
@else
    <div class="table-responsive">
        <table class="table table-dark table-hover text-white align-middle">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Cryptomonnaie</th>
                    <th>Montant (USD)</th>
                    <th>Quantité</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $tx)
                    <tr>
                        <td>
                            <span class="badge {{ $tx->type === 'achat' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($tx->type) }}
                            </span>
                        </td>
                        <td>{{ ucfirst($tx->crypto_id) }}</td>
                        <td>${{ number_format($tx->amount_usd, 2) }}</td>
                        <td>{{ number_format($tx->quantity, 8) }}</td>
                        <td>{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection

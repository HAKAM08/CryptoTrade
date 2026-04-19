@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<style>
    body {
        background-color: #111827;
        color: #f3f4f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    .dashboard-header h4 {
        font-size: 1.6rem;
        font-weight: 600;
        color: #facc15;
    }
    .dashboard-header .balance {
        font-size: 1.2rem;
        font-weight: 500;
        background: #1e293b;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        color: #22c55e;
        transition: background 0.3s ease;
    }
    .dashboard-header .balance:hover {
        background: #334155;
    }
    .crypto-table {
        background-color: #1f2937;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
        animation: fadeIn 0.8s ease;
    }
    table th {
        color: #facc15;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.05rem;
        border-bottom: 1px solid #374151;
    }
    table td {
        vertical-align: middle;
    }
    .crypto-img {
        width: 28px;
        margin-right: 8px;
    }
    .btn-info-custom {
        background-color: #facc15;
        color: #000;
        border: none;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    .btn-info-custom:hover {
        background-color: #eab308;
        transform: scale(1.05);
    }
    .text-green {
        color: #22c55e;
    }
    .text-red {
        color: #ef4444;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container mt-4">
    <div class="dashboard-header">
        <h4>👋 Bienvenue, <strong>{{ auth()->user()->name }}</strong></h4>
        <div class="balance">💰 Solde : ${{ number_format(auth()->user()->solde_usd, 2) }}</div>
    </div>
<div class="mb-4">
    <form id="searchForm" class="d-flex" style="max-width: 400px;" onsubmit="return redirectToCrypto();">
        <input type="text" id="searchInput" class="form-control me-2" placeholder="🔍 Rechercher une cryptomonnaie...">
        <button class="btn btn-info-custom" type="submit">Rechercher</button>
    </form>
    <div id="searchFeedback" class="text-warning mt-2" style="display: none;">Recherche en cours...</div>
</div>

    <div class="crypto-table">
        <h5 class="mb-3 text-warning">💰 Cours des cryptomonnaies</h5>
        <div class="table-responsive">
            <table class="table table-borderless align-middle text-white">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Symbole</th>
                        <th>Prix</th>
                        <th>Variation</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cryptos as $crypto)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $crypto['image'] }}" alt="{{ $crypto['name'] }}" class="crypto-img">
                                    {{ $crypto['name'] }}
                                </div>
                            </td>
                            <td class="text-uppercase">{{ $crypto['symbol'] }}</td>
                            <td>${{ number_format($crypto['current_price'], 2) }}</td>
                            <td>
                                @php $change = $crypto['price_change_percentage_24h']; @endphp
                                <span class="{{ $change >= 0 ? 'text-green' : 'text-red' }}">
                                    {{ number_format($change, 2) }}%
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('crypto.show', $crypto['id']) }}" class="btn btn-info-custom">+ d'infos</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Aucune donnée disponible</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    function redirectToCrypto() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const feedback = document.getElementById('searchFeedback');
        if (!query) return false;

        feedback.style.display = 'block';
        feedback.innerText = "Recherche en cours...";

        fetch(`https://api.coingecko.com/api/v3/coins/list`)
            .then(response => response.json())
            .then(coins => {
                const match = coins.find(coin =>
                    coin.id.toLowerCase() === query ||
                    coin.symbol.toLowerCase() === query ||
                    coin.name.toLowerCase() === query
                );

                if (match) {
                    window.location.href = `/crypto/${match.id}`;
                } else {
                    feedback.innerText = "❌ Aucune cryptomonnaie trouvée.";
                }
            })
            .catch(() => {
                feedback.innerText = "❌ Erreur de connexion à l’API.";
            });

        return false;
    }
</script>

@endsection

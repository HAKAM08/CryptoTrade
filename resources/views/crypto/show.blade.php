@extends('layouts.app')

@section('title', 'Détails - ' . $crypto['name'])

@section('content')
<style>
    body {
        background-color: #111827;
        color: #f3f4f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .crypto-card {
        background-color: #1f2937;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 0 12px rgba(0,0,0,0.3);
        animation: fadeIn 0.5s ease;
    }
    .crypto-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }
    .crypto-header img {
        width: 40px;
        margin-right: 10px;
    }
    .crypto-name {
        font-size: 2rem;
        font-weight: 600;
        color: #facc15;
    }
    .price-box {
        background: #111827;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 500;
    }
    .btn-action {
        background-color: #facc15;
        color: #000;
        font-weight: 600;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        margin-right: 10px;
        transition: all 0.3s ease;
    }
    .btn-action:hover {
        background-color: #eab308;
        transform: scale(1.03);
    }
    .description-box {
        max-height: 200px;
        overflow-y: auto;
        background-color: #111827;
        padding: 1rem;
        border-radius: 10px;
        border: 1px solid #374151;
    }
    .back-link {
        color: #facc15;
        text-decoration: none;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container mt-4">
    <div class="crypto-card">
        <div class="crypto-header mb-4">
            <div class="d-flex align-items-center">
                <img src="{{ $crypto['image']['small'] }}" alt="{{ $crypto['name'] }}">
                <span class="crypto-name">{{ $crypto['name'] }} ({{ strtoupper($crypto['symbol']) }})</span>
            </div>
            <div class="price-box">
                <strong>Prix : </strong> ${{ number_format($crypto['market_data']['current_price']['usd'], 2) }}
                &nbsp; | &nbsp;
                <strong>Variation 24h :</strong>
                @php $change = $crypto['market_data']['price_change_percentage_24h']; @endphp
                <span class="{{ $change >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($change, 2) }}%
                </span>
            </div>
        </div>

        <div class="mb-4">
<canvas id="priceChart" height="130"></canvas>
        </div>
<div class="mb-4">
    <form id="tradeForm" method="POST">
        @csrf
        <div class="row g-3 align-items-center">
            <div class="col-auto">
                <select id="operation" name="operation" class="form-select" style="min-width: 140px;" required>
                    <option value="">Choisir</option>
                    <option value="buy">Acheter</option>
                    <option value="sell">Vendre</option>
                </select>
            </div>
            <div class="col-auto">
                <input type="number" name="amount" id="amount" class="form-control" placeholder="Montant USD" min="1" style="min-width: 160px;" required>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-action" id="submitBtn" disabled>Valider</button>
            </div>
        </div>
    </form>
</div>


     @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ❌ {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif


        <div class="description-box mb-3">
            <h6 class="text-warning">À propos de {{ $crypto['name'] }}</h6>
            <p>{!! $crypto['description']['en'] ?? 'Aucune description disponible.' !!}</p>
        </div>

        <p><a href="{{ route('dashboard') }}" class="back-link">← Retour au tableau de bord</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('priceChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Historique du prix (USD)',
                data: {!! json_encode($values) !!},
                borderColor: '#facc15',
                backgroundColor: 'rgba(250, 204, 21, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: false }
            }
        }
    });
  const operationSelect = document.getElementById('operation');
    const form = document.getElementById('tradeForm');
    const submitBtn = document.getElementById('submitBtn');

    operationSelect.addEventListener('change', function () {
        const op = this.value;
        if (op === "buy") {
            form.action = "{{ route('crypto.buy', $crypto['id']) }}";
            submitBtn.disabled = false;
            submitBtn.innerText = "Acheter";
        } else if (op === "sell") {
            form.action = "{{ route('crypto.sell', $crypto['id']) }}";
            submitBtn.disabled = false;
            submitBtn.innerText = "Vendre";
        } else {
            submitBtn.disabled = true;
            submitBtn.innerText = "Valider";
        }
    });

</script>
@endsection

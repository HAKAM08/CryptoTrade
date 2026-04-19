@extends('layouts.app')

@section('title', 'Déposer de l’argent')

@section('content')
<style>
    body {
        background-color: #111827;
        color: #f3f4f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .deposit-card {
        background-color: #1f2937;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 0 12px rgba(0,0,0,0.3);
        max-width: 500px;
        margin: 50px auto;
        animation: fadeIn 0.5s ease;
    }
    .deposit-card h3 {
        color: #facc15;
        font-weight: bold;
        margin-bottom: 1.5rem;
    }
    .form-control {
        background-color: #111827;
        border: 1px solid #374151;
        color: #f3f4f6;
    }
    .form-control:focus {
        background-color: #0f172a;
        color: #fff;
        border-color: #facc15;
        box-shadow: 0 0 0 0.15rem rgba(250, 204, 21, 0.25);
    }
    .btn-deposit {
        background-color: #facc15;
        color: #000;
        font-weight: bold;
        padding: 10px 24px;
        border-radius: 8px;
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-deposit:hover {
        background-color: #eab308;
        transform: scale(1.02);
    }
    .alert {
        margin-top: 20px;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="deposit-card">
    <h3 class="text-center">💵 Dépôt de fonds</h3>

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

    <form method="POST" action="{{ route('deposit') }}">
        @csrf
        <div class="mb-3">
            <label for="amount" class="form-label text-white">Montant à déposer (USD)</label>
            <input type="number" name="amount" id="amount" class="form-control" min="1" required placeholder="Ex : 50">
        </div>
        <button type="submit" class="btn btn-deposit mt-3">Déposer</button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}" class="text-warning text-decoration-none">← Retour au tableau de bord</a>
    </div>
</div>
@endsection

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta name="theme-color" content="#0e1117">

    <meta charset="UTF-8">
    <title>@yield('title', 'CryptoTrade')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0f172a; border-bottom: 1px solid #1e293b;">
    <div class="container-fluid px-4 py-2">
        <a class="navbar-brand text-warning fw-bold" href="{{ route('dashboard') }}">
            🔒 CryptoTrade
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCrypto" aria-controls="navbarCrypto" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse justify-content-end" id="navbarCrypto">
            <ul class="navbar-nav align-items-center gap-3">
                @auth
                    <li class="nav-item text-white">
                        👋 <strong>{{ auth()->user()->name }}</strong>
                    </li>
                    <li class="nav-item">
                        <span class="badge bg-success p-2">💰 Solde : ${{ number_format(auth()->user()->solde_usd, 2) }}</span>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('deposit.form') }}" class="btn btn-sm btn-outline-warning fw-semibold">Déposer</a>
                    </li>
                    <li class="nav-item">
    <a href="{{ route('wallet') }}" class="btn btn-sm btn-outline-light">Portefeuille</a>
</li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-light">Se déconnecter</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>


    <main class="container mt-4">
        @yield('content')
    </main>

<footer class="text-center text-light py-4 mt-5" style="background-color: #0f172a; border-top: 1px solid #1e293b;">
    <div class="container">
        <p class="mb-1">© {{ date('Y') }} CryptoTrade. Tous droits réservés.</p>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>

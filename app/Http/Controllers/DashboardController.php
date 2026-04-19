<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Appel API CoinGecko pour quelques cryptos
 $response = Http::get('https://api.coingecko.com/api/v3/coins/markets', [
    'vs_currency' => 'usd',
    'ids' => 'bitcoin,ethereum,cardano,solana,polkadot,ripple,chainlink,uniswap,stellar,tron,avalanche,dogecoin,binancecoin,cosmos,litecoin',
    'order' => 'market_cap_desc',
    'per_page' => 100,
    'page' => 1,
    'sparkline' => false,
]);


        $cryptos = $response->successful() ? $response->json() : [];

        return view('dashboard', compact('user', 'cryptos'));
    }
}

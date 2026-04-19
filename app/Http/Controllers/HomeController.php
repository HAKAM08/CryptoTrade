<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class HomeController extends Controller
{
public function index()
{
    $response = Http::get('https://api.coingecko.com/api/v3/coins/markets', [
        'vs_currency' => 'usd',
        'ids' => 'bitcoin,ethereum,cardano,solana,polkadot,dogecoin,litecoin,grass',
        'order' => 'market_cap_desc',
        'per_page' => 8,
        'page' => 1,
        'sparkline' => false,
    ]);

    $cryptos = $response->successful() ? $response->json() : [];

    return view('home', compact('cryptos'));
}
}

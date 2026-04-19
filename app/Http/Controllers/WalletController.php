<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Transaction;


class WalletController extends Controller
{
    public function form()
    {
        return view('wallet.deposit');
    }

    public function deposit(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1']);

        $user = auth()->user();
        $user->solde_usd += $request->amount;
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Montant déposé avec succès.');
    }
    
public function index()
{
    $user = auth()->user();

    // Récupérer toutes les cryptos que l'utilisateur possède
    $wallets = Wallet::where('user_id', $user->id)->get();

    // Liste des IDs à interroger dans l'API
    $cryptoIds = $wallets->pluck('crypto_id')->toArray();

    // Appel CoinGecko API
    $response = Http::get('https://api.coingecko.com/api/v3/coins/markets', [
        'vs_currency' => 'usd',
        'ids' => implode(',', $cryptoIds),
    ]);

    $cryptoPrices = collect($response->json())->keyBy('id');
        // Transactions de l'utilisateur
    $transactions = Transaction::where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

 return view('wallet.index', compact('wallets', 'cryptoPrices', 'transactions'));}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request; // ✅ Correct


class CryptoController extends Controller
{
   
public function show($id)
{
    // 1. Infos détaillées du crypto
    $cryptoResponse = Http::get("https://api.coingecko.com/api/v3/coins/{$id}");

    if (!$cryptoResponse->successful()) {
        abort(404, 'Cryptomonnaie introuvable.');
    }

    $crypto = $cryptoResponse->json();

    // 2. Historique des prix sur 7 jours (daily)
    $historyResponse = Http::get("https://api.coingecko.com/api/v3/coins/{$id}/market_chart", [
        'vs_currency' => 'usd',
        'days' => 7,
        'interval' => 'daily',
    ]);

    $historicalData = $historyResponse->successful() ? $historyResponse->json() : [];

    // 3. Préparer labels & prix
    $labels = [];
    $values = [];

    foreach ($historicalData['prices'] ?? [] as $point) {
        $labels[] = date('d M', $point[0] / 1000);
        $values[] = round($point[1], 2);
    }

    return view('crypto.show', compact('crypto', 'labels', 'values'));
}
public function buy(Request $request, $id)
{
    $request->validate(['amount' => 'required|numeric|min:1']);
    $user = auth()->user();

    // Récupérer le prix actuel via l’API
    $response = Http::get("https://api.coingecko.com/api/v3/coins/{$id}");
    if (!$response->successful()) {
        return back()->with('error', 'Impossible de récupérer les données de l’API.');
    }

    $crypto = $response->json();
    $price = $crypto['market_data']['current_price']['usd'];
    $amountUsd = $request->amount;
    $quantity = $amountUsd / $price;

    // 💰 Vérification du solde
    if ($user->solde_usd < $amountUsd) {
        return back()->with('error', 'Solde insuffisant pour effectuer cet achat.');
    }

    // ✅ Mise à jour du solde et du portefeuille
    $user->solde_usd -= $amountUsd;
    $user->save();

    $wallet = Wallet::firstOrCreate(
        ['user_id' => $user->id, 'crypto_id' => $crypto['id']],
        ['quantity' => 0]
    );

    $wallet->quantity += $quantity;
    $wallet->save();

    Transaction::create([
        'user_id' => $user->id,
        'crypto_id' => $crypto['id'],
        'type' => 'achat',
        'amount_usd' => $amountUsd,
        'quantity' => $quantity,
    ]);

    return back()->with('success', "Achat de $quantity {$crypto['symbol']} réussi pour \$$amountUsd.");
}

public function sell(Request $request, $id)
{
    $request->validate(['amount' => 'required|numeric|min:1']);
    $user = auth()->user();

    $response = Http::get("https://api.coingecko.com/api/v3/coins/{$id}");
    if (!$response->successful()) return back()->with('error', 'Erreur API.');

    $crypto = $response->json();
    $price = $crypto['market_data']['current_price']['usd'];
    $quantity = $request->amount / $price;

    $wallet = Wallet::where('user_id', $user->id)->where('crypto_id', $crypto['id'])->first();

    if (!$wallet || $wallet->quantity < $quantity) {
        return back()->with('error', 'Quantité insuffisante.');
    }

    $wallet->quantity -= $quantity;
    $wallet->save();

    $user->solde_usd += $request->amount;
    $user->save();

    Transaction::create([
        'user_id' => $user->id,
        'crypto_id' => $crypto['id'],
        'type' => 'vente',
        'amount_usd' => $request->amount,
        'quantity' => $quantity,
    ]);

    return back()->with('success', 'Vente effectuée.');
}
}

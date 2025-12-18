<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wallet;

class WalletController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_name' => 'required|regex:/^[\pL\s\-]+$/u|max:255',
            'currency'   => 'required|string|size:3',
        ]);

        $wallet = Wallet::create([
            'owner_name' => $validated['owner_name'],
            'currency'   => strtoupper($validated['currency']),
            'balance'    => 0,
        ]);

        return response()->json([
                                    'status' => 'success',
                                    'data'   => $wallet,
                                ], 201);
    }

    /**
     * GET /wallets
     * Optional filters:
     * - owner_name
     * - currency
     */
    public function index(Request $request)
    {
        $wallets = Wallet::query()
            ->when(
                $request->filled('owner_name'),
                fn ($q) => $q->where('owner_name', 'like', '%' . $request->owner_name . '%')
            )
            ->when(
                $request->filled('currency'),
                fn ($q) => $q->where('currency', strtoupper($request->currency))
            )
            ->orderBy('id')
            ->get();

        return response()->json([
                                    'status' => 'success',
                                    'data'   => $wallets,
                                ], 200);
    }

    /**
     * GET /wallets/{wallet}
     */
    public function show(Wallet $wallet)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $wallet,
        ], 200);
    }

    /**
     * GET /wallets/{wallet}/balance
     */
    public function balance(Wallet $wallet)
    {
        return response()->json([
            'status' => 'success',
            'data'   => [
                'wallet_id' => $wallet->id,
                'balance'   => $wallet->balance,
                'currency'  => $wallet->currency,
            ],
        ], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\{Wallet, Transaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    /**
     * POST /wallets/{wallet}/deposit
     */
    public function deposit(Request $request, Wallet $wallet)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
        ]);

        $idempotencyKey = $request->header('Idempotency-Key');

        return DB::transaction(function () use ($wallet, $request, $idempotencyKey) {

            if ($idempotencyKey &&
                $wallet->transactions()->where('idempotency_key', $idempotencyKey)->exists()
            ) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Deposit already processed',
                ], Response::HTTP_OK);
            }

            $wallet->increment('balance', $request->amount);

            $wallet->transactions()->create([
                'type'             => 'deposit',
                'amount'           => $request->amount,
                'idempotency_key'  => $idempotencyKey,
            ]);

            return response()->json([
                'status' => 'success',
                'data'   => $wallet->fresh(),
            ], Response::HTTP_OK);
        });
    }

    /**
     * POST /wallets/{wallet}/withdraw
     */
    public function withdraw(Request $request, Wallet $wallet)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
        ]);

        if ($wallet->balance < $request->amount) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Insufficient balance',
            ], Response::HTTP_BAD_REQUEST);
        }

        $idempotencyKey = $request->header('Idempotency-Key');

        return DB::transaction(function () use ($wallet, $request, $idempotencyKey) {

            if ($idempotencyKey &&
                $wallet->transactions()->where('idempotency_key', $idempotencyKey)->exists()
            ) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Withdrawal already processed',
                ], Response::HTTP_OK);
            }

            $wallet->decrement('balance', $request->amount);

            $wallet->transactions()->create([
                'type'            => 'withdraw',
                'amount'          => $request->amount,
                'idempotency_key' => $idempotencyKey,
            ]);

            return response()->json([
                'status' => 'success',
                'data'   => $wallet->fresh(),
            ], Response::HTTP_OK);
        });
    }

    /**
     * GET /wallets/{wallet}/transactions
     */
    public function history(Request $request, Wallet $wallet)
    {
        $transactions = $wallet->transactions()
            ->when($request->filled('type'),
                fn ($q) => $q->where('type', $request->type)
            )
            ->when($request->filled('from'),
                fn ($q) => $q->whereDate('created_at', '>=', $request->from)
            )
            ->when($request->filled('to'),
                fn ($q) => $q->whereDate('created_at', '<=', $request->to)
            )
            ->orderBy('created_at')
            ->paginate(10);

        return response()->json([
            'status' => 'success',
            'data'   => $transactions,
        ], Response::HTTP_OK);
    }
}


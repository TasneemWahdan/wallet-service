<?php

namespace App\Http\Controllers;

use App\Models\{Wallet, Transaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TransferController extends Controller
{
    /**
     * POST /transfers
     */
    public function transfer(Request $request)
    {
        $request->validate([
            'from_wallet_id' => 'required|exists:wallets,id',
            'to_wallet_id'   => 'required|exists:wallets,id|different:from_wallet_id',
            'amount'         => 'required|integer|min:1',
        ]);

        $idempotencyKey = $request->header('Idempotency-Key');

        return DB::transaction(function () use ($request, $idempotencyKey) {

            if ($idempotencyKey &&
                Transaction::where('idempotency_key', $idempotencyKey)->exists()
            ) {
                return response()->json([
                    'status'  => 'success',
                    'message' => 'Transfer already processed',
                ], Response::HTTP_OK);
            }

            $fromWallet = Wallet::lockForUpdate()->findOrFail($request->from_wallet_id);
            $toWallet   = Wallet::lockForUpdate()->findOrFail($request->to_wallet_id);

            if ($fromWallet->currency !== $toWallet->currency) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Currency mismatch',
                ], Response::HTTP_BAD_REQUEST);
            }

            if ($fromWallet->balance < $request->amount) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Insufficient balance',
                ], Response::HTTP_BAD_REQUEST);
            }

            $fromWallet->decrement('balance', $request->amount);
            $toWallet->increment('balance', $request->amount);

            Transaction::create([
                'wallet_id'         => $fromWallet->id,
                'type'              => 'transfer_out',
                'amount'            => $request->amount,
                'related_wallet_id' => $toWallet->id,
                'idempotency_key'   => $idempotencyKey,
            ]);

            Transaction::create([
                'wallet_id'         => $toWallet->id,
                'type'              => 'transfer_in',
                'amount'            => $request->amount,
                'related_wallet_id' => $fromWallet->id,
                'idempotency_key'   => $idempotencyKey,
            ]);

            return response()->json([
                'status' => 'success',
                'data'   => [
                    'from_wallet' => $fromWallet->fresh(),
                    'to_wallet'   => $toWallet->fresh(),
                ],
            ], Response::HTTP_OK);
        });
    }
}

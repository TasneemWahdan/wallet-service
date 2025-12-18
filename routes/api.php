<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{WalletController, TransactionController, TransferController};
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/health', fn () => ['status' => 'ok']);

Route::post('/wallets', [WalletController::class, 'store']);
Route::get('/wallets', [WalletController::class, 'index']);
Route::get('/wallets/{wallet}', [WalletController::class, 'show']);
Route::get('/wallets/{wallet}/balance', [WalletController::class, 'balance']);

Route::post('/wallets/{wallet}/deposit', [TransactionController::class, 'deposit']);
Route::post('/wallets/{wallet}/withdraw', [TransactionController::class, 'withdraw']);
Route::post('/transfers', [TransferController::class, 'transfer']);

Route::get('/wallets/{wallet}/transactions', [TransactionController::class, 'history']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

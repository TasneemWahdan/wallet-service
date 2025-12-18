<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained();
            $table->enum('type', ['deposit', 'withdraw', 'transfer_in', 'transfer_out']);
            $table->bigInteger('amount');
            $table->foreignId('related_wallet_id')->nullable(); // self reference for transfers only
            $table->string('idempotency_key')->nullable();
            $table->timestamps();

            $table->unique(['wallet_id', 'idempotency_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

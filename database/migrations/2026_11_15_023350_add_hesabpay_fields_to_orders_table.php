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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_gateway', 30)->nullable();
            $table->string('payment_session_id', 100)->nullable()->unique();
            $table->string('payment_transaction_id', 100)->nullable()->unique();
            $table->timestamp('payment_expires_at', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['payment_session_id']);
            $table->dropUnique(['payment_transaction_id']);
            $table->dropColumn([
                'payment_gateway',
                'payment_session_id',
                'payment_transaction_id',
                'payment_expires_at',
            ]);
        });
    }
};

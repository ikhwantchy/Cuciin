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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gateway')->nullable()->after('payment_method'); // xendit, midtrans, manual
            $table->string('payment_type')->nullable()->after('gateway'); // qris, va, ewallet
            $table->string('external_id')->nullable()->after('payment_type'); // ID from gateway
            $table->string('proof_path')->nullable()->after('external_id'); // For manual transfer proof
            $table->json('raw_callback')->nullable()->after('proof_path'); // Store gateway callback
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['gateway', 'payment_type', 'external_id', 'proof_path', 'raw_callback']);
        });
    }
};

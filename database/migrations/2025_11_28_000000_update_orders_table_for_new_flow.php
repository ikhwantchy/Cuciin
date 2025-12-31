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
            $table->string('payment_proof_path')->nullable()->after('payment_status');
            $table->decimal('additional_charge', 10, 2)->default(0)->after('total_amount');
            
            // Try to make columns nullable. 
            // Note: This might fail on SQLite if doctrine/dbal is not installed or if table has data.
            // If it fails, we will handle 0 as null in logic.
            // $table->decimal('total_weight', 8, 2)->nullable()->change();
            // $table->decimal('total_amount', 10, 2)->nullable()->change();
            // $table->decimal('final_amount', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof_path', 'additional_charge']);
        });
    }
};

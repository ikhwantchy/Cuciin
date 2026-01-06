<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check and add columns only if they don't exist
            
            // Midtrans Integration (PRIORITY)
            if (!Schema::hasColumn('orders', 'midtrans_order_id')) {
                $table->string('midtrans_order_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'midtrans_transaction_id')) {
                $table->string('midtrans_transaction_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'midtrans_payment_type')) {
                $table->string('midtrans_payment_type')->nullable();
            }
            if (!Schema::hasColumn('orders', 'midtrans_transaction_status')) {
                $table->string('midtrans_transaction_status')->nullable();
            }
            if (!Schema::hasColumn('orders', 'midtrans_transaction_time')) {
                $table->timestamp('midtrans_transaction_time')->nullable();
            }
            if (!Schema::hasColumn('orders', 'midtrans_settlement_time')) {
                $table->timestamp('midtrans_settlement_time')->nullable();
            }
            if (!Schema::hasColumn('orders', 'midtrans_fraud_status')) {
                $table->string('midtrans_fraud_status')->nullable();
            }
            
            // Weighing Data
            if (!Schema::hasColumn('orders', 'actual_weight')) {
                $table->decimal('actual_weight', 8, 2)->nullable();
            }
            if (!Schema::hasColumn('orders', 'price_per_kg')) {
                $table->decimal('price_per_kg', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->nullable();
            }
            if (!Schema::hasColumn('orders', 'admin_fee')) {
                $table->decimal('admin_fee', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('orders', 'delivery_fee')) {
                $table->decimal('delivery_fee', 10, 2)->default(0);
            }
            
            // Courier Assignment
            if (!Schema::hasColumn('orders', 'pickup_courier_id')) {
                $table->unsignedBigInteger('pickup_courier_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'delivery_courier_id')) {
                $table->unsignedBigInteger('delivery_courier_id')->nullable();
            }
            if (!Schema::hasColumn('orders', 'pickup_time')) {
                $table->timestamp('pickup_time')->nullable();
            }
            if (!Schema::hasColumn('orders', 'delivery_time')) {
                $table->timestamp('delivery_time')->nullable();
            }
            if (!Schema::hasColumn('orders', 'pickup_notes')) {
                $table->text('pickup_notes')->nullable();
            }
            if (!Schema::hasColumn('orders', 'delivery_notes')) {
                $table->text('delivery_notes')->nullable();
            }
            
            // Additional Timestamps
            if (!Schema::hasColumn('orders', 'weighed_at')) {
                $table->timestamp('weighed_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'completed_at')) {
                $table->timestamp('completed_at')->nullable();
            }
        });
        
        // Add foreign keys separately
        Schema::table('orders', function (Blueprint $table) {
            // Check if foreign key exists using standard Laravel/PDO approach usually isn't direct
            // But we can check if the column exists (we just added it) and try to add FK.
            // A safer way compatible with both databases if we wanted is just try-catch block
            // or querying information_schema for MySQL specifically.
            
            // However, a simple way that often works in Laravel migrations when we are unsure
            // is to rely on the fact we just created the columns above IF they didn't exist.
            // But we need to be careful about the constraint name duplication.
            
            // Let's use a safe try-catch approach which is robust
            try {
                $table->foreign('pickup_courier_id')->references('id')->on('employees')->onDelete('set null');
            } catch (\Exception $e) {
                // Ignore if FK already exists
            }

            try {
                $table->foreign('delivery_courier_id')->references('id')->on('employees')->onDelete('set null');
            } catch (\Exception $e) {
                // Ignore if FK already exists
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop foreign keys if they exist
            try {
                $table->dropForeign(['pickup_courier_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['delivery_courier_id']);
            } catch (\Exception $e) {}
            
            // Drop columns if they exist
            $columns = [
                'pickup_courier_id',
                'delivery_courier_id',
                'pickup_time',
                'delivery_time',
                'pickup_notes',
                'delivery_notes',
                'actual_weight',
                'price_per_kg',
                'subtotal',
                'admin_fee',
                'delivery_fee',
                'midtrans_order_id',
                'midtrans_transaction_id',
                'midtrans_payment_type',
                'midtrans_transaction_status',
                'midtrans_transaction_time',
                'midtrans_settlement_time',
                'midtrans_fraud_status',
                'weighed_at',
                'paid_at',
                'completed_at',
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

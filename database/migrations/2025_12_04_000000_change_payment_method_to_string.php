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
        // For SQLite: We need to recreate the table without CHECK constraint
        // For MySQL: We can just alter the column
        
        $driver = DB::connection()->getDriverName();
        
        if ($driver === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN, so we need to recreate
            Schema::table('payments', function (Blueprint $table) {
                // Create temporary column
                $table->string('payment_method_new', 50)->nullable();
            });
            
            // Copy data
            DB::statement('UPDATE payments SET payment_method_new = payment_method');
            
            // Drop old column and rename new one
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('payment_method');
            });
            
            Schema::table('payments', function (Blueprint $table) {
                $table->renameColumn('payment_method_new', 'payment_method');
            });
        } else {
            // MySQL: Simple ALTER
            DB::statement('ALTER TABLE payments MODIFY payment_method VARCHAR(50) NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting would require knowing the original enum values
        // For safety, we'll just leave it as string
    }
};

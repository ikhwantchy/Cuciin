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
        Schema::table('services', function (Blueprint $table) {
            // Add new columns
            $table->integer('estimated_time')->nullable()->after('type');
            $table->enum('estimated_unit', ['hours', 'days'])->default('hours')->after('estimated_time');
        });

        // Copy data from estimated_hours to estimated_time if column exists
        if (Schema::hasColumn('services', 'estimated_hours')) {
            DB::table('services')->update([
                'estimated_time' => DB::raw('estimated_hours'),
                'estimated_unit' => 'hours'
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['estimated_time', 'estimated_unit']);
        });
    }
};

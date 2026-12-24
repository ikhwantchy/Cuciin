<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The first migrations declared these columns as ENUM/timestamp values the app
 * no longer uses. SQLite accepted anything; MySQL and MariaDB reject the
 * statuses and the "09:00-12:00" pickup slots the app writes today.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('pickup_time', 50)->nullable()->change();
            $table->string('status', 50)->default('diterima')->change();
            $table->string('payment_status', 50)->default('belum_dihitung')->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('status', 50)->default('pending')->change();
        });

        if (!Schema::hasColumn('orders', 'estimated_completion')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->date('estimated_completion')->nullable()->after('pickup_date');
            });
        }

        $renames = [
            'status' => ['dibatalkan' => 'batal', 'dalam_proses' => 'dalam_pengerjaan', 'menunggu_pembayaran' => 'dalam_pengerjaan'],
            'payment_status' => ['paid' => 'lunas', 'partial' => 'bayar_sebagian', 'unpaid' => 'belum_dibayar'],
        ];

        foreach ($renames as $column => $values) {
            foreach ($values as $old => $new) {
                DB::table('orders')->where($column, $old)->update([$column => $new]);
            }
        }
    }

    public function down(): void
    {
        // The old column types cannot hold the current values, so only the
        // added column is removed.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('estimated_completion');
        });
    }
};

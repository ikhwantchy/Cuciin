<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update old payment statuses to new Indonesian statuses
        $paymentStatusMapping = [
            'unpaid' => 'belum_dibayar',
            'paid' => 'lunas',
            'partial' => 'menunggu_verifikasi',
            'pending' => 'belum_dibayar',
        ];

        foreach ($paymentStatusMapping as $old => $new) {
            DB::table('payments')
                ->where('status', $old)
                ->update(['status' => $new]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the status updates
        $paymentStatusMapping = [
            'belum_dibayar' => 'unpaid',
            'lunas' => 'paid',
            'menunggu_verifikasi' => 'partial',
        ];

        foreach ($paymentStatusMapping as $new => $old) {
            DB::table('payments')
                ->where('status', $new)
                ->update(['status' => $old]);
        }
    }
};

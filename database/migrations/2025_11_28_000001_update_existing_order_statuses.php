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
        // Update old order statuses to new Indonesian statuses
        $statusMapping = [
            'pending' => 'menunggu_penjemputan',
            'processing' => 'dalam_proses',
            'completed' => 'selesai',
            'delivered' => 'selesai',
            'cancelled' => 'batal',
        ];

        foreach ($statusMapping as $old => $new) {
            DB::table('orders')
                ->where('status', $old)
                ->update(['status' => $new]);
        }

        // Update old payment statuses to new Indonesian statuses
        $paymentStatusMapping = [
            'unpaid' => 'belum_dibayar',
            'paid' => 'lunas',
            'partial' => 'menunggu_verifikasi',
            'pending' => 'belum_dibayar',
        ];

        foreach ($paymentStatusMapping as $old => $new) {
            DB::table('orders')
                ->where('payment_status', $old)
                ->update(['payment_status' => $new]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the status updates
        $statusMapping = [
            'menunggu_penjemputan' => 'pending',
            'dalam_proses' => 'processing',
            'selesai' => 'completed',
            'batal' => 'cancelled',
        ];

        foreach ($statusMapping as $new => $old) {
            DB::table('orders')
                ->where('status', $new)
                ->update(['status' => $old]);
        }

        $paymentStatusMapping = [
            'belum_dibayar' => 'unpaid',
            'lunas' => 'paid',
            'menunggu_verifikasi' => 'partial',
        ];

        foreach ($paymentStatusMapping as $new => $old) {
            DB::table('orders')
                ->where('payment_status', $new)
                ->update(['payment_status' => $old]);
        }
    }
};

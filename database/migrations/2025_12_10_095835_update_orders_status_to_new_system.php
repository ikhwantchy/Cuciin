<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Update to NEW 5-status system
     */
    public function up(): void
    {
        // Update existing orders to new status system
        DB::table('orders')->where('status', 'pending')->update(['status' => 'diterima']);
        DB::table('orders')->where('status', 'menunggu_penjemputan')->update(['status' => 'diterima']);
        DB::table('orders')->where('status', 'sedang_dijemput')->update(['status' => 'diterima']);
        DB::table('orders')->where('status', 'sedang_ditimbang')->update(['status' => 'dalam_pengerjaan']);
        DB::table('orders')->where('status', 'menunggu_pembayaran')->update(['status' => 'dalam_pengerjaan']);
        DB::table('orders')->where('status', 'dalam_proses')->update(['status' => 'dalam_pengerjaan']);
        DB::table('orders')->where('status', 'siap_diantar')->update(['status' => 'siap_diambil_diantar']);
        // dalam_pengantaran and selesai stay the same
    }

    /**
     * Reverse the migrations - Rollback to OLD 9-status system
     */
    public function down(): void
    {
        // Rollback to old status (best effort - some granularity lost)
        DB::table('orders')->where('status', 'diterima')->update(['status' => 'pending']);
        DB::table('orders')->where('status', 'dalam_pengerjaan')->update(['status' => 'dalam_proses']);
        DB::table('orders')->where('status', 'siap_diambil_diantar')->update(['status' => 'siap_diantar']);
    }
};

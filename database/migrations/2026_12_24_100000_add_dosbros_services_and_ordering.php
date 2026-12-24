<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // name, price, category, price_from, estimate label, longest estimate in hours, description
    private const SERVICES = [
        ['Deepclean', 55000, 'Sepatu', false, '2-3 hari', 72, 'Pembersihan mendalam untuk semua jenis bahan sepatu.'],
        ['Repaint', 150000, 'Sepatu', true, '5-7 hari', 168, 'Mengembalikan warna asli atau mengganti warna sepatu.'],
        ['Repair', 45000, 'Sepatu', true, '1-2 hari', 48, 'Perbaikan sol lepas, jahitan, atau ganti aksesori.'],
        ['Paket 5 (Free 1)', 300000, 'Paket', false, '3-5 hari', 120, 'Cuci 5 pasang sepatu, gratis 1 pasang.'],
        ['Paket Family', 500000, 'Paket', false, '3-5 hari', 120, 'Cuci 10 pasang sepatu sekaligus.'],
        ['Sameday', 85000, 'Express', false, 'Kurang dari 12 jam', 12, 'Cuci sepatu selesai di hari yang sama.'],
        ['Nextday', 65000, 'Express', false, '24 jam', 24, 'Cuci sepatu selesai keesokan harinya.'],
        ['Kids / Flat Shoes / Heels', 45000, 'Sepatu lain', false, '2-3 hari', 72, 'Sepatu anak, flat shoes, dan heels.'],
        ['Ransel', 50000, 'Tas', false, '2-3 hari', 72, 'Cuci tas ransel harian.'],
        ['Tas Gunung / Carrier', 65000, 'Tas', true, '3-5 hari', 120, 'Cuci tas gunung dan carrier.'],
        ['Tas Wanita', 70000, 'Tas', true, '3-5 hari', 120, 'Perawatan tas wanita sesuai bahannya.'],
    ];

    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('category', 50)->nullable()->after('description');
            $table->boolean('price_from')->default(false)->after('price_per_piece');
            $table->string('estimate_label', 50)->nullable()->after('estimated_hours');
            $table->unsignedInteger('sort_order')->default(100);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('placed_online')->default(false)->after('customer_id');
            $table->string('handover', 20)->nullable()->after('address_id');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('material', 50)->nullable()->after('item_name');
        });

        // Until now an address was the only sign of an order placed online.
        DB::table('orders')->whereNotNull('address_id')->update(['placed_online' => true, 'handover' => 'pickup']);

        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('message');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('work_results', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('before_path');
            $table->string('after_path');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Old services stay in the table because past orders point to them.
        DB::table('services')->update(['status' => 'inactive']);

        foreach (self::SERVICES as $index => [$name, $price, $category, $from, $label, $hours, $description]) {
            DB::table('services')->insert([
                'name' => $name,
                'description' => $description,
                'category' => $category,
                'price_per_kg' => 0,
                'price_per_piece' => $price,
                'price_from' => $from,
                'type' => 'piece',
                'estimated_time' => $hours % 24 ? $hours : $hours / 24,
                'estimated_unit' => $hours % 24 ? 'hours' : 'days',
                'estimated_hours' => $hours,
                'estimate_label' => $label,
                'sort_order' => $index + 1,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Services that already have orders are kept, only without the new columns.
        DB::table('services')
            ->whereIn('name', array_column(self::SERVICES, 0))
            ->whereNotIn('id', DB::table('order_items')->select('service_id'))
            ->delete();

        Schema::dropIfExists('work_results');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('site_settings');
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('material'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn(['placed_online', 'handover']));
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn(['category', 'price_from', 'estimate_label', 'sort_order']));
    }
};

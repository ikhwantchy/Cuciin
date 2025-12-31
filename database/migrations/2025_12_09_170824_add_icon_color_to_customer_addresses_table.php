<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('customer_addresses', function (Blueprint $table) {
            $table->string('icon')->default('fa-home')->after('label');
            $table->string('color')->default('#3b82f6')->after('icon');
        });
    }

    public function down()
    {
        Schema::table('customer_addresses', function (Blueprint $table) {
            $table->dropColumn(['icon', 'color']);
        });
    }
};

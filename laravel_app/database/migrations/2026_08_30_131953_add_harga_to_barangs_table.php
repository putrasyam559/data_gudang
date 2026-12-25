<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->decimal('harga_modal', 15, 2)->default(0)->after('stok_saat_ini');
            $table->decimal('harga_jual', 15, 2)->default(0)->after('harga_modal');
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['harga_modal', 'harga_jual']);
        });
    }
};
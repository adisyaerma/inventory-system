<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packing_materials', function (Blueprint $table) {
            // true = harga tidak diambil dari master, tapi diisi manual per baris di form bill
            // (mis. palet dan peti custom). Harga di master hanya referensi.
            $table->boolean('harga_manual')->default(false)->after('harga');
        });
    }

    public function down(): void
    {
        Schema::table('packing_materials', function (Blueprint $table) {
            $table->dropColumn('harga_manual');
        });
    }
};
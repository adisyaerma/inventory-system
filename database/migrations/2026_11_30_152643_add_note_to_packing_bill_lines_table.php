<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packing_bill_lines', function (Blueprint $table) {
            // Catatan per baris material, mis. ukuran kardus custom "100x10x10 cm".
            $table->string('catatan', 255)->nullable()->after('satuan');
        });
    }

    public function down(): void
    {
        Schema::table('packing_bill_lines', function (Blueprint $table) {
            $table->dropColumn('catatan');
        });
    }
};
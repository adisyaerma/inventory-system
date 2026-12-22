<?php

use App\Models\PackingKoli;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Nama tabel isi koli diambil dari relasi PackingKoli::items(), jadi tidak perlu ditebak. */
    private function table(): string
    {
        return (new PackingKoli)->items()->getRelated()->getTable();
    }

    public function up(): void
    {
        Schema::table($this->table(), function (Blueprint $table) {
            // Qty item yang ada di koli ini. Satu item bisa dibagi ke beberapa koli.
            // NULL = tidak dicatat (bill lama).
            $table->decimal('qty', 12, 3)->nullable()->after('item_label');
        });
    }

    public function down(): void
    {
        Schema::table($this->table(), function (Blueprint $table) {
            $table->dropColumn('qty');
        });
    }
};
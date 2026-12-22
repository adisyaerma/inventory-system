<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Paket material packing: kombinasi material + qty yang sering dipakai
 * (mis. "Dus kecil standar"), supaya di form bill cukup 1 klik.
 *
 * lines: [{ "material_id": 3, "qty": 1 }, { "material_id": 5, "qty": 0.5 }]
 */
class PackingPreset extends Model
{
    protected $fillable = [
        'nama',
        'lines',
        'created_by',
    ];

    protected $casts = [
        'lines' => 'array',
    ];

    /** Bentuk ringkas untuk dikirim ke halaman (form bill & halaman paket). */
    public function toPayload(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'lines' => collect($this->lines ?? [])->map(fn ($l) => [
                'material_id' => (int) $l['material_id'],
                'qty' => (float) $l['qty'],
            ])->values()->all(),
        ];
    }
}
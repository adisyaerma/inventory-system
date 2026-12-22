<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackingMaterial extends Model
{
    protected $fillable = ['kode', 'nama', 'satuan', 'deskripsi', 'harga', 'harga_manual', 'aktif'];

    protected $casts = [
        'harga' => 'decimal:2',
        'harga_manual' => 'boolean',
        'aktif' => 'boolean',
    ];

    public function lines()
    {
        return $this->hasMany(PackingBillLine::class);
    }
}
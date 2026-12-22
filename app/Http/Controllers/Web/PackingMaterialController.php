<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PackingBillLine;
use App\Models\PackingMaterial;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackingMaterialController extends Controller
{
    /** Awalan kode material otomatis: MAT-001, MAT-002, ... */
    private const KODE_PREFIX = 'MAT-';

    public function index()
    {
        return view('packing_materials', [
            // Urut kode: MAT-001, MAT-002, ... Kode di luar pola itu (mis. CRTN-CUSTOM) ada di bawahnya.
            'materials' => PackingMaterial::all()
                ->sortBy(fn ($m) => self::kodeSortKey($m->kode))
                ->values(),
        ]);
    }

    /**
     * Kode dibuat otomatis (MAT-001, MAT-002, ...), user tidak mengisi kode.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        for ($try = 0; ; $try++) {
            $kode = self::nextKodeFrom(PackingMaterial::pluck('kode')->all());

            try {
                PackingMaterial::create($data + ['kode' => $kode]);
                break;
            } catch (QueryException $e) {
                // Dua orang menambah bersamaan -> kode kembar; ulangi dengan nomor berikutnya.
                if ($try >= 4 || ! in_array((string) $e->getCode(), ['23000', '23505'], true)) {
                    throw $e;
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil ditambahkan dengan kode '.$kode.'.',
        ]);
    }

    public function update(Request $request, PackingMaterial $packingMaterial)
    {
        $packingMaterial->update($this->validated($request, $packingMaterial));

        return response()->json(['success' => true, 'message' => 'Material berhasil diperbarui.']);
    }

    /**
     * Material yang sudah pernah dipakai di bill tidak dihapus (supaya riwayat
     * tetap utuh), cukup dinonaktifkan.
     */
    public function destroy(PackingMaterial $packingMaterial)
    {
        if (PackingBillLine::where('packing_material_id', $packingMaterial->id)->exists()) {
            $packingMaterial->update(['aktif' => false]);

            return response()->json([
                'success' => true,
                'deactivated' => true,
                'message' => 'Material sudah pernah dipakai di bill, jadi dinonaktifkan (tidak dihapus).',
            ]);
        }

        $packingMaterial->delete();

        return response()->json(['success' => true, 'message' => 'Material berhasil dihapus.']);
    }

    /** Nomor dari kode berpola MAT-nnn (null kalau kode tidak berpola itu, mis. CRTN-CUSTOM). */
    protected static function kodeNumber(?string $kode): ?int
    {
        return preg_match('/^'.preg_quote(self::KODE_PREFIX, '/').'(\d+)$/i', trim((string) $kode), $m)
            ? (int) $m[1]
            : null;
    }

    /** Kunci urut: nomor MAT dulu (kecil ke besar), lalu kode lain menurut abjad. */
    protected static function kodeSortKey(?string $kode): array
    {
        return [self::kodeNumber($kode) ?? PHP_INT_MAX, strtolower((string) $kode)];
    }

    /** Kode berikutnya = nomor MAT terbesar yang ada + 1, minimal 3 digit (MAT-001). */
    protected static function nextKodeFrom(array $kodes): string
    {
        $max = 0;

        foreach ($kodes as $kode) {
            $max = max($max, self::kodeNumber($kode) ?? 0);
        }

        return self::KODE_PREFIX.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    protected function validated(Request $request, ?PackingMaterial $material = null): array
    {
        // Kode tidak divalidasi / diubah user: dibuat otomatis saat material ditambah.
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            // Material "harga manual" tidak perlu harga (diisi user di form bill).
            'harga' => [Rule::requiredIf(! $request->boolean('harga_manual')), 'nullable', 'numeric', 'min:0'],
            'harga_manual' => ['nullable', 'boolean'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama material wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'deskripsi.max' => 'Deskripsi terlalu panjang (maksimal 1000 karakter).',
        ]);

        $data['aktif'] = $request->boolean('aktif', true);
        $data['harga_manual'] = $request->boolean('harga_manual', false);
        $data['harga'] = $data['harga'] ?? 0;

        return $data;
    }
}
<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PackingBillLine;
use App\Models\PackingMaterial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackingMaterialController extends Controller
{
    public function index()
    {
        return view('packing_materials', [
            'materials' => PackingMaterial::orderByDesc('aktif')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        PackingMaterial::create($this->validated($request));

        return response()->json(['success' => true, 'message' => 'Material berhasil ditambahkan.']);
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

    /** Kode otomatis berikutnya: MAT-001, MAT-002, ... (mengikuti nomor terbesar yang sudah ada). */
    protected function nextKode(): string
    {
        $max = 0;

        foreach (PackingMaterial::where('kode', 'like', 'MAT-%')->pluck('kode') as $kode) {
            if (preg_match('/^MAT-(\d+)$/', $kode, $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        return 'MAT-'.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    protected function validated(Request $request, ?PackingMaterial $material = null): array
    {
        $data = $request->validate([
            // Kode boleh diketik sendiri (mis. CRTN-CUSTOM). Kosong = dibuat otomatis (MAT-001, ...) saat tambah,
            // atau tetap memakai kode lama saat ubah.
            'kode' => ['nullable', 'string', 'max:255', Rule::unique('packing_materials', 'kode')->ignore($material?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            // Material "harga manual" tidak perlu harga (diisi user di form bill).
            'harga' => [Rule::requiredIf(! $request->boolean('harga_manual')), 'nullable', 'numeric', 'min:0'],
            'harga_manual' => ['nullable', 'boolean'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'kode.unique' => 'Kode sudah dipakai.',
            'nama.required' => 'Nama material wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'deskripsi.max' => 'Deskripsi terlalu panjang (maksimal 1000 karakter).',
        ]);

        $kode = trim((string) ($data['kode'] ?? ''));
        $data['kode'] = $kode !== '' ? $kode : ($material->kode ?? $this->nextKode());

        $data['aktif'] = $request->boolean('aktif', true);
        $data['harga_manual'] = $request->boolean('harga_manual', false);
        $data['harga'] = $data['harga'] ?? 0;

        return $data;
    }
}
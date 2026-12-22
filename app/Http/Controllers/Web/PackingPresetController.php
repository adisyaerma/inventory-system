<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PackingMaterial;
use App\Models\PackingPreset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Halaman kelola paket material packing (buat / ubah / hapus).
 * Paket juga bisa disimpan cepat dari form Bill Packing (route store yang sama).
 */
class PackingPresetController extends Controller
{
    public function index()
    {
        $materials = PackingMaterial::orderBy('nama')->get()->keyBy('id');

        $rows = PackingPreset::orderBy('nama')->get()->map(function (PackingPreset $p) use ($materials) {
            $total = 0;

            $lines = collect($p->lines ?? [])->map(function ($l) use ($materials, &$total) {
                $m = $materials->get((int) $l['material_id']);
                $qty = (float) $l['qty'];
                $sub = $m ? round($qty * (float) $m->harga, 2) : 0;
                $total += $sub;

                return [
                    'material_id' => (int) $l['material_id'],
                    'qty' => $qty,
                    'nama' => $m->nama ?? 'Material dihapus',
                    'satuan' => $m->satuan ?? '',
                    'aktif' => $m ? (bool) $m->aktif : false,
                    'subtotal' => $sub,
                ];
            })->values()->all();

            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'lines' => $lines,
                'total' => $total,
            ];
        });

        return view('packing_presets', [
            'presets' => $rows,
            'materials' => $materials->where('aktif', true)->values()
                ->map(fn ($m) => $m->only(['id', 'kode', 'nama', 'satuan', 'harga']))->values(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $exists = PackingPreset::where('nama', $data['nama'])->first();

        // Dari halaman paket: nama kembar ditolak. Dari form bill: replace=1 setelah user setuju menimpa.
        if ($exists && ! $request->boolean('replace')) {
            return response()->json([
                'success' => false,
                'message' => 'Nama paket "'.$data['nama'].'" sudah dipakai. Pakai nama lain atau ubah paket yang ada.',
            ], 422);
        }

        $payload = ['lines' => $data['lines'], 'created_by' => $this->currentUser($request)];

        $preset = $exists
            ? tap($exists)->update($payload)
            : PackingPreset::create(['nama' => $data['nama']] + $payload);

        return response()->json([
            'success' => true,
            'message' => 'Paket "'.$preset->nama.'" tersimpan.',
            'preset' => $preset->toPayload(),
        ]);
    }

    public function update(Request $request, PackingPreset $preset)
    {
        $data = $this->validated($request, $preset);

        $preset->update(['nama' => $data['nama'], 'lines' => $data['lines']]);

        return response()->json([
            'success' => true,
            'message' => 'Paket berhasil diperbarui.',
            'preset' => $preset->toPayload(),
        ]);
    }

    public function destroy(PackingPreset $preset)
    {
        $preset->delete();

        return response()->json(['success' => true, 'message' => 'Paket berhasil dihapus.']);
    }

    protected function validated(Request $request, ?PackingPreset $preset = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('packing_presets', 'nama')->ignore($preset?->id)],
            'lines' => ['required', 'array', 'min:1', 'max:30'],
            'lines.*.material_id' => ['required', 'integer', 'exists:packing_materials,id'],
            'lines.*.qty' => ['required', 'numeric', 'gt:0', 'max:999999'],
        ], [
            'nama.required' => 'Nama paket wajib diisi.',
            'nama.max' => 'Nama paket terlalu panjang (maksimal 100 karakter).',
            'nama.unique' => 'Nama paket sudah dipakai.',
            'lines.required' => 'Paket harus berisi minimal 1 material.',
            'lines.min' => 'Paket harus berisi minimal 1 material.',
            'lines.*.material_id.required' => 'Pilih material di setiap baris.',
            'lines.*.qty.gt' => 'Qty harus lebih dari 0.',
        ]);

        $data['nama'] = trim($data['nama']);

        // Material yang sama digabung (qty dijumlahkan).
        $data['lines'] = collect($data['lines'])
            ->groupBy('material_id')
            ->map(fn ($g, $materialId) => [
                'material_id' => (int) $materialId,
                'qty' => round((float) $g->sum('qty'), 3),
            ])
            ->values()
            ->all();

        return $data;
    }

    protected function currentUser(Request $request): string
    {
        return $request->header('Cf-Access-Authenticated-User-Email') ?: 'System';
    }
}
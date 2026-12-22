@extends('master')
@section('title', 'Rincian Bill ' . $d['so_number'])
@section('content')

    @php
        $rp = fn($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        $qty = fn($v) => rtrim(rtrim(number_format((float) $v, 3, ',', '.'), '0'), ',');

        // Satu daftar bagian (koli + material bersama) dipakai untuk tampilan DAN untuk fitur salin.
        $sections = [];
        foreach ($d['kolis'] as $i => $k) {
            $sections[] = [
                'key' => 'k' . $i,
                'title' => $d['multi'] ? 'Koli ' . $k['no_koli'] : 'Material yang dipakai',
                'items' => $k['items'],
                'lines' => $k['lines'],
                'subtotal' => $k['subtotal'],
                'shared' => false,
            ];
        }
        if (count($d['shared']['lines'])) {
            $sections[] = [
                'key' => 'shared',
                'title' => 'Material Bersama (semua koli)',
                'items' => [],
                'lines' => $d['shared']['lines'],
                'subtotal' => $d['shared']['subtotal'],
                'shared' => true,
            ];
        }
    @endphp

    {{-- ================= BAR ATAS: KEMBALI + AKSI ================= --}}
    <div class="bd-top">
        <a href="{{ $d['urls']['back'] }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke History
        </a>

        <div class="bd-actions">
            <a href="{{ $d['urls']['excel'] }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
            <a href="{{ $d['urls']['print'] }}" target="_blank" class="btn btn-sm btn-outline-success">
                <i class="bi bi-printer me-1"></i> Cetak / PDF
            </a>
            <a href="{{ $d['urls']['edit'] }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit Bill
            </a>
        </div>
    </div>

    {{-- ================= RINGKASAN BILL ================= --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bd-hero">
            <div>
                <div class="bd-label">No. SO</div>
                <h3 class="fw-bold mb-1">
                    {{ $d['so_number'] }}
                    <button type="button" class="bd-copy-mini" data-copy="{{ $d['so_number'] }}" title="Salin No. SO">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </h3>
                <div class="text-muted">{{ $d['customer'] }}</div>
            </div>

            <div class="bd-hero-right">
                <span class="badge bg-{{ $d['status']['color'] }}-subtle text-{{ $d['status']['color'] }}">
                    {{ $d['status']['label'] }}
                </span>
                <div class="bd-label mt-2">Total biaya packing</div>
                <div class="bd-total">{{ $rp($d['total']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="bd-info">
                <div class="bd-label">Tanggal bill</div>
                <div class="fw-semibold">{{ $d['tanggal'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bd-info">
                <div class="bd-label">Jumlah koli</div>
                <div class="fw-semibold">{{ count($d['kolis']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bd-info">
                <div class="bd-label">Dibuat oleh</div>
                <div class="fw-semibold text-break">{{ $d['dibuat_oleh'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bd-info">
                <div class="bd-label">Terakhir diubah</div>
                @if ($d['diubah_oleh'])
                    <div class="fw-semibold">{{ $d['diubah_pada'] }}</div>
                    <div class="bd-sub text-break">oleh {{ $d['diubah_oleh'] }}</div>
                @else
                    <div class="text-muted">Belum pernah diubah</div>
                @endif
            </div>
        </div>
        <div class="col-12">
            <div class="bd-info">
                <div class="bd-label">Barang di SO ini</div>
                @forelse ($d['items'] as $code)
                    <span class="bd-chip">{{ $code }}</span>
                @empty
                    <span class="text-muted">-</span>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ================= MATERIAL PER KOLI ================= --}}
    @forelse ($sections as $sec)
        <div class="card border-0 shadow-sm mb-4 {{ $sec['shared'] ? 'bd-shared' : '' }}">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h5 class="mb-1 fw-bold">
                        <i class="bi {{ $sec['shared'] ? 'bi-layers' : 'bi-box-seam' }} me-1"></i>{{ $sec['title'] }}
                    </h5>
                    @if (count($sec['items']))
                        <div>
                            <span class="text-muted small me-1">Isi koli:</span>
                            @foreach ($sec['items'] as $item)
                                <span class="bd-chip">{{ $item }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-body px-4 pb-4">
                @if (count($sec['lines']))
                    <div class="table-responsive">
                        <table class="table bd-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width:44px">No</th>
                                    <th>Material</th>
                                    <th>Deskripsi</th>
                                    <th>Ukuran / catatan</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sec['lines'] as $n => $l)
                                    <tr>
                                        <td class="text-muted">{{ $n + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $l['nama_material'] }}</div>
                                            @if ($l['kode'])
                                                <div class="bd-sub">{{ $l['kode'] }}</div>
                                            @endif
                                        </td>
                                        <td class="bd-wrap">
                                            {!! $l['deskripsi'] ? e($l['deskripsi']) : '<span class="text-muted">-</span>' !!}
                                        </td>
                                        <td class="bd-wrap">
                                            {!! $l['catatan'] ? '<span class="bd-note">' . e($l['catatan']) . '</span>' : '<span class="text-muted">-</span>' !!}
                                        </td>
                                        <td class="text-end text-nowrap">{{ $qty($l['qty']) }} {{ $l['satuan'] }}</td>
                                        <td class="text-end text-nowrap">{{ $rp($l['harga']) }}</td>
                                        <td class="text-end text-nowrap fw-semibold">{{ $rp($l['subtotal']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-muted">Belum ada material di bagian ini.</div>
                @endif
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body text-center text-muted py-5">
                Bill ini belum punya material.
                <a href="{{ $d['urls']['edit'] }}">Klik untuk mengisi</a>.
            </div>
        </div>
    @endforelse

    <div class="bd-grand">
        <span>Total biaya packing</span>
        <strong>{{ $rp($d['total']) }}</strong>
    </div>

    <div id="bdToast" class="bd-toast" role="status" aria-live="polite"></div>

    @push('script')
        <style>
            .bd-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: .5rem;
                margin-bottom: 1rem;
            }

            .bd-actions {
                display: flex;
                flex-wrap: wrap;
                gap: .4rem;
            }

            .bd-hero {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 1rem;
                padding: 1.4rem 1.5rem;
            }

            .bd-hero-right {
                text-align: right;
            }

            .bd-label {
                font-size: .72rem;
                font-weight: 700;
                letter-spacing: .04em;
                text-transform: uppercase;
                color: #8a93a3;
                margin-bottom: .15rem;
            }

            .bd-total {
                font-size: 1.7rem;
                font-weight: 800;
                color: #2f4ea2;
                line-height: 1.1;
            }

            .bd-info {
                height: 100%;
                padding: .8rem 1rem;
                border: 1px solid #eceef2;
                border-radius: .75rem;
                background: #fff;
            }

            .bd-sub {
                font-size: .75rem;
                color: #8a93a3;
            }

            .bd-chip {
                display: inline-block;
                margin: 0 .3rem .3rem 0;
                padding: .1rem .6rem;
                border: 1px solid #dfe3e9;
                border-radius: 999px;
                background: #f8f9fb;
                font-size: .78rem;
            }

            .bd-copy-mini {
                border: 0;
                background: transparent;
                color: #9aa1bd;
                font-size: 1rem;
                padding: 0 .3rem;
                cursor: pointer;
                vertical-align: middle;
            }

            .bd-copy-mini:hover {
                color: #4f46e5;
            }

            .bd-shared {
                background: #fffaf0;
            }

            .bd-table thead th {
                font-size: .72rem;
                text-transform: uppercase;
                letter-spacing: .03em;
                color: #6b7390;
                background: #f4f5ff;
                border-bottom: 0;
                white-space: nowrap;
            }

            .bd-table td {
                padding-top: .7rem;
                padding-bottom: .7rem;
            }

            .bd-wrap {
                min-width: 180px;
                max-width: 340px;
                white-space: normal;
                font-size: .86rem;
            }

            .bd-note {
                display: inline-block;
                padding: .1rem .5rem;
                border-radius: .4rem;
                background: #eef0ff;
                color: #3b3f73;
                font-weight: 600;
            }

            .bd-grand {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                padding: 1rem 1.3rem;
                border-radius: .85rem;
                background: #eef3ff;
                color: #2f4ea2;
                font-size: 1rem;
                margin-bottom: 2rem;
            }

            .bd-grand strong {
                font-size: 1.4rem;
            }

            .bd-toast {
                position: fixed;
                right: 1.2rem;
                bottom: 1.2rem;
                z-index: 20000;
                max-width: 320px;
                padding: .7rem 1rem;
                border-radius: .6rem;
                background: #1f2937;
                color: #fff;
                font-size: .86rem;
                opacity: 0;
                transform: translateY(8px);
                pointer-events: none;
                transition: opacity .2s, transform .2s;
            }

            .bd-toast.show {
                opacity: 1;
                transform: translateY(0);
            }

            .bd-toast.error {
                background: #b42318;
            }

            @media (max-width: 575.98px) {
                .bd-hero-right {
                    text-align: left;
                }

                .bd-actions .btn {
                    flex: 1 1 auto;
                }
            }
        </style>

        <script>
            $(function() {
                // ---------- Notifikasi kecil ----------
                let toastTimer = null;

                function toast(msg, isError) {
                    const $t = $('#bdToast');
                    $t.text(msg).toggleClass('error', !!isError).addClass('show');
                    clearTimeout(toastTimer);
                    toastTimer = setTimeout(() => $t.removeClass('show'), 2000);
                }

                // ---------- Salin ke clipboard (dengan cadangan untuk http biasa) ----------
                function fallbackCopy(text, ok) {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    let done = false;
                    try {
                        done = document.execCommand('copy');
                    } catch (e) {}
                    ta.remove();
                    done ? toast(ok) : toast('Gagal menyalin. Blok teksnya lalu tekan Ctrl+C.', true);
                }

                function copyText(text, ok) {
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(() => toast(ok))
                            .catch(() => fallbackCopy(text, ok));
                    } else {
                        fallbackCopy(text, ok);
                    }
                }

                $(document).on('click', '[data-copy]', function() {
                    copyText(String($(this).data('copy')), 'Tersalin');
                });
            });
        </script>
    @endpush

@endsection
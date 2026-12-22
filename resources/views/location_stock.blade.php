@extends('master')
@section('title', 'Stok Lokasi')
@section('content')
    {{-- ================= TEMA MODAL (selaras Staging Out) ================= --}}
    <style>
        /* ---------- Kerangka modal ---------- */
        .modal-aesthetic .modal-content {
            border: 0;
            border-radius: 1.5rem;
            overflow: hidden;
            background: #f5f6fb;
            box-shadow: 0 25px 60px -12px rgba(30, 41, 90, .35);
            max-height: calc(100vh - 2rem);
        }

        /* form yang membungkus modal-content (dialog > form > content) */
        .modal-aesthetic .modal-dialog>form {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-height: calc(100vh - 2rem);
        }

        .modal-aesthetic .modal-dialog>form>.modal-content {
            flex: 1 1 auto;
            min-height: 0;
            max-height: none;
        }

        /* form di dalam modal-content (content > form) */
        .modal-aesthetic .modal-content>form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .modal-aesthetic .modal-body {
            overflow-y: auto;
            min-height: 0;
        }

        /* ---------- Header (hero) ---------- */
        .modal-aesthetic .as-hero {
            align-items: flex-start;
            padding: 1.5rem 2rem 1.25rem;
            background: #fff;
            border: 0;
            border-bottom: 1px solid #eceef5;
            flex-shrink: 0;
        }

        .modal-aesthetic .as-hero-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 1rem;
            font-size: 1.5rem;
            color: #4f46e5;
            background: #eef0ff;
        }

        .modal-aesthetic .as-hero-icon svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        .modal-aesthetic .as-hero h4,
        .modal-aesthetic .as-hero h5 {
            color: #2b3350;
            letter-spacing: -.01em;
        }

        .modal-aesthetic .as-hero small {
            color: #8a93a8 !important;
        }

        .modal-aesthetic .as-hero .btn-close {
            margin: 0 0 0 auto;
            padding: .6rem;
            border-radius: .7rem;
            background-color: #f1f2f9;
            background-size: .65rem;
            opacity: .75;
            transition: all .15s;
        }

        .modal-aesthetic .as-hero .btn-close:hover {
            opacity: 1;
            background-color: #e6e8f5;
        }

        /* ---------- Body & footer ---------- */
        .modal-aesthetic .modal-body.as-body {
            padding: 1.5rem 2rem .75rem;
            background: #f5f6fb;
        }

        .modal-aesthetic .modal-footer.as-footer {
            display: flex;
            justify-content: flex-end;
            gap: .6rem;
            padding: 1rem 2rem 1.4rem;
            background: #f5f6fb;
            border: 0;
            flex-shrink: 0;
        }

        .modal-aesthetic .as-btn-save,
        .modal-aesthetic .as-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            font-size: .875rem;
            line-height: 1.5;
            font-weight: 600;
            cursor: pointer;
            transition: filter .15s, background .15s, box-shadow .15s;
        }

        .modal-aesthetic .as-btn-save {
            padding: .6rem 1.6rem;
            border-radius: .8rem;
            color: #fff;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            box-shadow: 0 10px 22px -8px rgba(79, 70, 229, .65);
        }

        .modal-aesthetic .as-btn-save:hover {
            color: #fff;
            filter: brightness(1.08);
        }

        .modal-aesthetic .as-btn-cancel {
            padding: .6rem 1.3rem;
            border-radius: .8rem;
            color: #5a6482;
            background: #e9ebf5;
        }

        .modal-aesthetic .as-btn-cancel:hover {
            color: #2b3350;
            background: #dfe2f0;
        }

        .modal-aesthetic .as-btn-save:disabled,
        .modal-aesthetic .as-btn-cancel:disabled {
            opacity: .6;
            filter: none;
            pointer-events: none;
        }

        /* ---------- Kartu ---------- */
        .modal-aesthetic .as-card,
        .modal-aesthetic .modal-body .card {
            position: relative;
            background: #fff;
            border: 0 !important;
            border-radius: 1.1rem !important;
            box-shadow: 0 2px 10px -4px rgba(43, 51, 80, .12) !important;
            overflow: visible;
        }

        .modal-aesthetic .as-card {
            padding: 1.25rem 1.4rem 1.4rem 1.7rem;
        }

        .modal-aesthetic .as-card::before,
        .modal-aesthetic .modal-body .card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 1.1rem;
            bottom: 1.1rem;
            width: 5px;
            border-radius: 0 6px 6px 0;
            background: linear-gradient(180deg, #4f46e5, #db2777);
        }

        .modal-aesthetic .modal-body .card>.card-header {
            background: transparent !important;
            border: 0 !important;
            padding: 1.25rem 1.4rem .25rem 1.7rem !important;
        }

        .modal-aesthetic .modal-body .card>.card-body {
            padding: 1rem 1.4rem 1.4rem 1.7rem !important;
        }

        .modal-aesthetic .as-card-title {
            display: flex;
            align-items: center;
            gap: .7rem;
            margin-bottom: 1.1rem;
        }

        .modal-aesthetic .as-card-title strong {
            display: block;
            color: #2b3350;
            font-size: .98rem;
        }

        .modal-aesthetic .as-card-title small {
            color: #8a93a8;
        }

        .modal-aesthetic .as-card-icon,
        .modal-aesthetic .modal-body h5>i {
            width: 2.4rem;
            height: 2.4rem;
            flex-shrink: 0;
            display: inline-grid;
            place-items: center;
            border-radius: .8rem;
            font-size: 1.2rem;
            color: #4f46e5 !important;
            background: #eef0ff;
            margin: 0 !important;
        }

        .modal-aesthetic .modal-body h5>i.text-success {
            color: #db2777 !important;
            background: #fdf0f7;
        }

        .modal-aesthetic .modal-body h5.fw-bold {
            display: flex;
            align-items: center;
            gap: .7rem;
            color: #2b3350;
            font-size: .98rem;
        }

        .modal-aesthetic .bg-light.rounded-3 {
            background: #f3f4ff !important;
            border: 1px dashed #c7cbf0;
            border-radius: .9rem !important;
        }

        .modal-aesthetic hr {
            border-color: #eceef5;
            opacity: 1;
        }

        .modal-aesthetic .alert-primary {
            color: #4f46e5;
            background: linear-gradient(135deg, #eef0ff, #f6f3ff);
            border: 1px dashed #c7cbf0;
            border-radius: .9rem;
        }

        .modal-aesthetic .alert-primary h5 {
            color: #2b3350;
        }

        /* ---------- Label ---------- */
        .modal-aesthetic .form-label {
            display: block;
            margin-bottom: .3rem;
            font-size: .68rem !important;
            font-weight: 700 !important;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #8a93a8 !important;
        }

        /* Baris judul kolom (Lokasi / Lot / Qty / Aksi): tetap sebaris */
        .modal-aesthetic .row.fw-semibold.small.text-secondary {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            margin-bottom: .4rem !important;
            padding: 0 .1rem;
            font-size: .68rem !important;
            font-weight: 700 !important;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #8a93a8 !important;
        }

        .modal-aesthetic .row.fw-semibold.small.text-secondary .text-muted {
            color: #a5adc2 !important;
            letter-spacing: 0;
            text-transform: none;
        }

        /* Subjudul di bawah judul seksi: sejajar dengan teks judul (setelah ikon) */
        .modal-aesthetic .modal-body h5.fw-bold+small {
            display: block;
            margin: .2rem 0 0 3.1rem;
            color: #8a93a8 !important;
        }

        /* Baris lokasi: semua kontrol setinggi sama */
        .modal-aesthetic .location-item {
            align-items: stretch !important;
        }

        .modal-aesthetic .location-item>[class*="col-"] {
            display: flex;
            align-items: stretch;
        }

        .modal-aesthetic .location-item>[class*="col-"]>.form-control,
        .modal-aesthetic .location-item>[class*="col-"]>.form-select,
        .modal-aesthetic .location-item>[class*="col-"]>.ts-wrapper {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
        }

        .modal-aesthetic .location-item .ts-wrapper .ts-control {
            height: 100%;
            min-height: 42px;
            display: flex;
            align-items: center;
        }

        .modal-aesthetic .location-item .form-control {
            min-height: 42px;
        }

        .modal-aesthetic .location-item .btnRemove {
            width: 100%;
            min-height: 42px;
            display: grid;
            place-items: center;
            padding: 0;
        }

        /* ---------- Input ---------- */
        .modal-aesthetic .form-control,
        .modal-aesthetic .form-select {
            border: 1.5px solid #e6e9f2;
            background-color: #f8f9fd;
            border-radius: .75rem;
            padding: .5rem .8rem;
            font-size: .875rem;
            color: #2b3350;
            box-shadow: none;
            transition: border-color .15s, box-shadow .15s, background-color .15s;
        }

        .modal-aesthetic .form-select {
            padding-right: 2.25rem;
        }

        .modal-aesthetic .form-control::placeholder {
            color: #a5adc2;
        }

        .modal-aesthetic .form-control:focus,
        .modal-aesthetic .form-select:focus {
            outline: 0;
            background-color: #fff;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, .12);
        }

        .modal-aesthetic .form-control.is-invalid,
        .modal-aesthetic .form-select.is-invalid {
            border-color: #e11d48;
            background-color: #fff5f7;
        }

        .modal-aesthetic .location-item .form-control {
            padding-left: .65rem;
            padding-right: .65rem;
        }

        /* Input group: ikon + field jadi satu kapsul */
        .modal-aesthetic .input-group {
            flex-wrap: nowrap;
            border: 1.5px solid #e6e9f2;
            background: #f8f9fd;
            border-radius: .75rem;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }

        .modal-aesthetic .input-group>.form-control,
        .modal-aesthetic .input-group>.form-select,
        .modal-aesthetic .input-group>.input-group-text {
            border: 0 !important;
            border-radius: 0 !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        .modal-aesthetic .input-group>.input-group-text {
            width: 2.6rem;
            justify-content: center;
            padding-right: .2rem;
            font-size: 1.05rem;
            color: #a5adc2;
        }

        .modal-aesthetic .input-group:focus-within {
            background: #fff;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, .12);
        }

        .modal-aesthetic .input-group:has(.is-invalid) {
            border-color: #e11d48;
            background: #fff5f7;
        }

        /* ---------- Tom Select biar senada ---------- */
        .modal-aesthetic .ts-wrapper {
            width: 100%;
        }

        .modal-aesthetic .ts-wrapper.form-select,
        .modal-aesthetic .ts-wrapper.form-select-sm {
            border: 0;
            padding: 0;
            background: none;
            box-shadow: none;
        }

        .modal-aesthetic .ts-wrapper .ts-control {
            min-height: 40px;
            border: 1.5px solid #e6e9f2;
            border-radius: .75rem;
            background: #f8f9fd;
            padding: .45rem .8rem;
            font-size: .875rem;
            color: #2b3350;
            box-shadow: none;
        }

        .modal-aesthetic .ts-wrapper.focus .ts-control {
            background: #fff;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, .12);
        }

        .modal-aesthetic .input-group .ts-wrapper {
            flex: 1 1 auto;
            width: 1%;
        }

        .modal-aesthetic .input-group .ts-wrapper .ts-control,
        .modal-aesthetic .input-group .ts-wrapper.focus .ts-control {
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .modal-aesthetic .ts-dropdown {
            z-index: 1070;
            border: 0;
            border-radius: .75rem;
            box-shadow: 0 16px 36px -10px rgba(43, 51, 80, .3);
            overflow: hidden;
        }

        .modal-aesthetic .ts-dropdown .active {
            background: #eef0ff;
            color: #4f46e5;
        }

        /* ---------- Tombol kecil di dalam body ---------- */
        .modal-aesthetic .as-pill-btn {
            border: 0;
            border-radius: 50rem;
            padding: .4rem 1rem;
            font-size: .8rem;
            font-weight: 600;
            color: #4f46e5;
            background: #eef0ff;
            transition: all .15s;
        }

        .modal-aesthetic .as-pill-btn:hover {
            color: #fff;
            background: #4f46e5;
        }

        .modal-aesthetic .btnRemove {
            border: 0;
            border-radius: .65rem;
            color: #e11d48;
            background: #fff1f4;
        }

        .modal-aesthetic .btnRemove:hover {
            color: #fff;
            background: #e11d48;
        }

        .modal-aesthetic .modal-body .btn-outline-secondary {
            border: 1.5px solid #dcdff0;
            border-radius: .7rem;
            font-weight: 600;
            color: #5a6482;
            background: #fff;
        }

        .modal-aesthetic .modal-body .btn-outline-secondary:hover {
            color: #4f46e5;
            border-color: #b9b4f7;
            background: #f6f3ff;
        }

        /* ---------- Modal import (langkah 1, 2, ...) ---------- */
        .modal-aesthetic .modal-body>.d-flex.gap-3 {
            padding: 1.1rem 1.25rem;
            margin-bottom: 1rem;
            background: #fff;
            border-radius: 1.1rem;
            box-shadow: 0 2px 10px -4px rgba(43, 51, 80, .12);
        }

        .modal-aesthetic .modal-body>hr {
            display: none;
        }

        .modal-aesthetic .badge.rounded-circle {
            display: inline-grid;
            place-items: center;
            background: linear-gradient(135deg, #4f46e5, #7c3aed) !important;
            box-shadow: 0 6px 14px -6px rgba(79, 70, 229, .7);
        }

        .modal-aesthetic .upload-box>.border {
            border: 2px dashed #c7cbe6 !important;
            border-radius: 1rem !important;
            background: #f8f9fd;
            transition: all .15s;
        }

        .modal-aesthetic .upload-box:hover>.border,
        .modal-aesthetic .upload-box.dragover>.border {
            border-color: #7c3aed !important;
            background: #f6f3ff;
            box-shadow: 0 8px 20px -10px rgba(124, 58, 237, .45);
        }

        .modal-aesthetic .upload-box svg {
            width: 2rem;
            height: 2rem;
            color: #7c3aed;
        }

        @media (max-width: 575.98px) {
            .modal-aesthetic .as-hero {
                padding: 1.1rem 1.1rem 1rem;
            }

            .modal-aesthetic .modal-body.as-body {
                padding: 1rem 1rem .5rem;
            }

            .modal-aesthetic .modal-footer.as-footer {
                padding: .9rem 1rem 1.1rem;
            }
        }

        /* ---------- Baris lokasi + lot (kompak) ---------- */
        .modal-aesthetic .loc-group+.loc-group {
            margin-top: .65rem;
            padding-top: .15rem;
            border-top: 1px dashed #dcdff0;
        }

        .modal-aesthetic .loc-same {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: .35rem;
            min-height: 42px;
            padding: 0 .75rem;
            font-size: .85rem;
            color: #6b7280;
            background: #f7f8ff;
            border-radius: .65rem;
        }

        .modal-aesthetic .loc-same i {
            color: #9aa0d6;
            font-size: 1.1rem;
        }

        .modal-aesthetic .loc-same-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .modal-aesthetic .loc-actions {
            gap: .35rem;
        }

        .modal-aesthetic .loc-actions button {
            flex: 1 1 0;
            min-width: 0;
            min-height: 42px;
            display: grid;
            place-items: center;
            padding: 0;
            border: 0;
            border-radius: .65rem;
            transition: all .15s;
        }

        .modal-aesthetic .loc-add-lot {
            color: #4f46e5;
            background: #eef0ff;
        }

        /* Tombol + cukup satu per lokasi (baris pertama); baris lot tambahan hanya sampah */
        .modal-aesthetic .loc-group>.loc-row:not(:first-child) .loc-add-lot {
            visibility: hidden;
            pointer-events: none;
        }

        .modal-aesthetic .loc-add-lot:hover {
            color: #fff;
            background: #4f46e5;
        }

        .modal-aesthetic .loc-rm {
            color: #e11d48;
            background: #fff1f4;
        }

        .modal-aesthetic .loc-rm:hover {
            color: #fff;
            background: #e11d48;
        }

        .modal-aesthetic .loc-lot.is-invalid {
            border-color: #e11d48;
        }
    </style>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Stok Lokasi</h4>
                <small class="text-muted">Kelola penempatan & jumlah stok barang per lokasi gudang</small>
            </div>
            <div class="float-end">
                <div class="d-flex flex-wrap gap-2 justify-content-end">

                    <button type="button" class="btn-sm btn btn-outline-danger d-none" id="btnBulkDelete">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M4 7h16M10 11v6M14 11v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
                        </svg>
                        <span class="d-none d-md-inline ms-1">Hapus (<span id="selectedCount">0</span>)</span>
                    </button>

                    <button type="button" class="btn-sm btn border-secondary bg-white border" data-bs-toggle="modal"
                        data-bs-target="#importLocationStockModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M4 13v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6M12 3v12m0 0l-3.5-3.5M12 15l3.5-3.5" />
                        </svg>
                        <span class="d-none d-md-inline ms-1">Import</span>
                    </button>

                    <a href="{{ route('location-stock.export') }}" class="btn-sm btn border border-secondary bg-white"
                        id="exportBtn">
                        <svg class="text-success" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                            viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor"
                                d="M8.71 7.71L11 5.41V15a1 1 0 0 0 2 0V5.41l2.29 2.3a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42l-4-4a1 1 0 0 0-.33-.21a1 1 0 0 0-.76 0a1 1 0 0 0-.33.21l-4 4a1 1 0 1 0 1.42 1.42M21 14a1 1 0 0 0-1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-4a1 1 0 0 0-2 0v4a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-4a1 1 0 0 0-1-1" />
                        </svg>
                        <span class="d-none d-md-inline ms-1">Export</span>
                    </a>

                    <!-- Button -->
                    <button data-bs-toggle="modal" data-bs-target="#addLocationStockModal" type="button"
                        class="btn btn-sm btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path fill="currentColor" d="M19 12.998h-6v6h-2v-6H5v-2h6v-6h2v6h6z" />
                        </svg>
                        <span class="d-none d-md-inline ms-1">Tambah</span>
                    </button>

                </div>

                <div class="modal fade modal-aesthetic" id="addLocationStockModal" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">

                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                        <div class="modal-content">

                            <form id="formLocationStock" action="{{ route('location-stock.store') }}" method="POST">

                                @csrf

                                <div class="modal-header as-hero">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="as-hero-icon"><i class="bx bx-map-pin"></i></div>
                                        <div>
                                            <h4 class="mb-0 fw-bold">Tambah Stok Barang</h4>
                                            <small>Pilih barang lalu tentukan lokasi penyimpanannya.</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body as-body">

                                    <div class="card shadow border-0 rounded-4">

                                        {{-- ================= HEADER ================= --}}
                                        <div class="card-header bg-white border-0 pt-4 pb-2 px-4">

                                            <h5 class="fw-bold mb-0">
                                                <i class="bi bi-box-seam text-primary me-2"></i>
                                                Pilih Barang
                                            </h5>

                                            <small class="text-muted">
                                                Cari barang berdasarkan kode atau nama.
                                            </small>

                                        </div>


                                        <div class="card-body px-4 pb-4">

                                            {{-- ================= BARANG ================= --}}
                                            <div class="mb-4">

                                                <label class="form-label fw-semibold">
                                                    Barang
                                                </label>

                                                <select id="itemSelect" name="item_id" class="form-select form-select-sm"
                                                    required>

                                                    <option value="">
                                                        Cari barang...
                                                    </option>

                                                </select>

                                            </div>


                                            {{-- ================= INFO BARANG ================= --}}
                                            <div id="selectedItemInfo" class="d-none mb-4">

                                                <div class="p-3 bg-light rounded-3">

                                                    <div class="row g-2 small">

                                                        <div class="col-md-4">
                                                            <span class="text-muted d-block">
                                                                Kode Internal
                                                            </span>

                                                            <span class="fw-semibold" id="selectedItemCode">
                                                            </span>
                                                        </div>


                                                        <div class="col-md-4">
                                                            <span class="text-muted d-block">
                                                                Nama
                                                            </span>

                                                            <span class="fw-semibold" id="selectedItemName">
                                                            </span>
                                                        </div>


                                                        <div class="col-md-4">
                                                            <span class="text-muted d-block">
                                                                Vendor
                                                            </span>

                                                            <span class="fw-semibold" id="selectedItemVendor">
                                                            </span>
                                                        </div>

                                                    </div>

                                                </div>

                                            </div>


                                            {{-- ================= PEMISAH ================= --}}
                                            <hr class="my-4">


                                            {{-- ================= LOKASI ================= --}}
                                            <div>

                                                <div class="d-flex justify-content-between align-items-center mb-3">

                                                    <div>

                                                        <h5 class="fw-bold mb-0">
                                                            <i class="bi bi-geo-alt text-success me-2"></i>
                                                            Lokasi Penyimpanan
                                                        </h5>

                                                        <small class="text-muted">
                                                            Tambahkan satu atau lebih lokasi penyimpanan.
                                                        </small>

                                                    </div>


                                                    <button type="button" id="btnAddLocation"
                                                        class="as-pill-btn">

                                                        <i class="bx bx-plus"></i>
                                                        Tambah Lokasi

                                                    </button>

                                                </div>


                                                {{-- ================= LOCATION CONTAINER ================= --}}
                                                <div class="row g-2 mb-2 fw-semibold small text-secondary">
                                                    <div class="col-5">Lokasi</div>
                                                    <div class="col-3">Lot <span class="fw-normal text-muted">(opsional)</span></div>
                                                    <div class="col-2">Qty</div>
                                                    <div class="col-2 text-center">Aksi</div>
                                                </div>
                                                <div id="locationContainer" class="loc-editor"></div>
                                                <small class="text-muted d-block mt-2">
                                                    <i class="bx bx-info-circle"></i>
                                                    Satu lokasi bisa punya beberapa lot: klik tombol <b>+</b> pada baris lokasi tersebut.
                                                    Tombol <b>Tambah Lokasi</b> di atas hanya untuk lokasi yang berbeda. Kosongkan Lot jika
                                                    barang tidak dikelola per lot.
                                                </small>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="modal-footer as-footer">

                                    <button type="button" class="as-btn-cancel" data-bs-dismiss="modal">

                                        Batal

                                    </button>

                                    <button type="submit" class="as-btn-save">

                                        <i class="bx bx-save me-1"></i>

                                        Simpan Stok

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>
            </div>

        </div>

        <div class="modal fade modal-aesthetic" id="importLocationStockModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <form action="{{ route('location-stock.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-content border-0 shadow">

                        <div class="modal-header as-hero">

                            <div class="d-flex align-items-center gap-3">

                                <div class="as-hero-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="fs-3 text-primary" width="1em"
                                        height="1em" viewBox="0 0 24 24">
                                        <path d="M0 0h24v24H0z" fill="none" />
                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 13v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6M12 3v12m0 0l-3.5-3.5M12 15l3.5-3.5" />
                                    </svg>
                                </div>

                                <div>
                                    <h5 class="mb-0 fw-bold">
                                        Impor Data Stok Lokasi
                                    </h5>

                                    <small class="text-muted">
                                        Import data stok lokasi dari file Excel
                                    </small>
                                </div>

                            </div>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                        </div>

                        <div class="modal-body as-body">

                            {{-- STEP 1 --}}
                            <div class="d-flex gap-3">
                                <div>
                                    <span class="badge rounded-circle bg-primary"
                                        style="width:32px;height:32px;line-height:24px;">
                                        1
                                    </span>
                                </div>

                                <div class="w-100">
                                    <h6 class="fw-bold mb-1">
                                        Unduh Template
                                    </h6>

                                    <p class="text-muted small mb-3">
                                        Gunakan template Excel berikut untuk menyiapkan data impor.
                                    </p>

                                    <a href="{{ route('location-stock.template') }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="me-1 fs-5" width="1em"
                                            height="1em" viewBox="0 0 24 24">
                                            <path d="M0 0h24v24H0z" fill="none" />
                                            <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 13v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6M12 3v12m0 0l-3.5-3.5M12 15l3.5-3.5" />
                                        </svg>

                                        Unduh Template Excel
                                    </a>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- STEP 2 --}}
                            <div class="d-flex gap-3">
                                <div>
                                    <span class="badge rounded-circle bg-primary"
                                        style="width:32px;height:32px;line-height:24px;">
                                        2
                                    </span>
                                </div>

                                <div class="w-100">

                                    <h6 class="fw-bold mb-1">
                                        Upload File
                                    </h6>

                                    <p class="text-muted small mb-3">
                                        Upload file Excel (.xlsx, .xls) sesuai template.
                                    </p>

                                    <label class="upload-box w-100">
                                        <input type="file" id="excelLocationStockFile" name="file"
                                            accept=".xlsx,.xls" required hidden>

                                        <div class="border border-2 border-primary-subtle rounded p-5 text-center">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="fs-4 mb-1" width="1em"
                                                height="1em" viewBox="0 0 24 24">
                                                <path d="M0 0h24v24H0z" fill="none" />
                                                <path fill="currentColor"
                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zm4 18H6V4h7v5h5z" />
                                            </svg>

                                            <div>
                                                <small class="fw-semibold">
                                                    Drag & drop file di sini
                                                </small>
                                            </div>

                                            <div>
                                                <small class="text-muted">
                                                    atau klik untuk memilih file
                                                </small>
                                            </div>

                                            <small class="text-muted">
                                                Maks. 5MB
                                            </small>

                                            <div id="selectedLocationStockFile" class="mt-2" style="display:none;">
                                                <small class="text-success fw-semibold">
                                                    ✓ File dipilih: <span id="locationStockFileName"></span>
                                                </small>
                                            </div>

                                        </div>
                                    </label>

                                </div>
                            </div>

                        </div>

                        <div class="modal-footer as-footer">
                            <button type="button" class="as-btn-cancel" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="as-btn-save">
                                <i class="bi bi-upload me-1"></i>
                                Import Data
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="container-fluid px-4">

            <style>
                .filter-label {
                    display: block;
                    font-size: .72rem;
                    font-weight: 600;
                    color: #8a93a3;
                    text-transform: uppercase;
                    letter-spacing: .02em;
                    margin-bottom: .3rem;
                }

                .exclude-row {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: .6rem .75rem;
                    margin-top: .9rem;
                    padding-top: .9rem;
                    border-top: 1px dashed #dde1e8;
                }

                .exclude-row .filter-label {
                    margin: 0;
                    display: flex;
                    align-items: center;
                    gap: .4rem;
                }

                /* ---------- Filter Incoterms (minimalis) ---------- */
                .exclude-row .filter-label {
                    font-size: .72rem;
                    font-weight: 600;
                    letter-spacing: .04em;
                    text-transform: uppercase;
                    color: #6c757d;
                }

                .incoterms-group {
                    display: flex;
                    align-items: center;
                    gap: .6rem;
                    flex: 1 1 auto;
                    max-width: 520px;
                }

                /* Segmented toggle: Kecualikan | Hanya */
                .inc-seg {
                    display: inline-flex;
                    flex-shrink: 0;
                    padding: 3px;
                    gap: 2px;
                    background: #f1f3f5;
                    border-radius: .6rem;
                }

                .inc-seg button {
                    border: 0;
                    background: transparent;
                    padding: .22rem .8rem;
                    font-size: .78rem;
                    font-weight: 600;
                    line-height: 1.4;
                    color: #6c757d;
                    border-radius: .45rem;
                    cursor: pointer;
                    transition: background .15s, color .15s, box-shadow .15s;
                }

                .inc-seg button:hover {
                    color: #343a40;
                }

                .inc-seg button.active {
                    background: #fff;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, .12);
                }

                .incoterms-group.mode-exclude .inc-seg button.active {
                    color: #c92a3a;
                }

                .incoterms-group.mode-only .inc-seg button.active {
                    color: #0d6efd;
                }

                /* select asli disembunyikan, dikendalikan lewat toggle */
                #incotermsMode {
                    display: none;
                }

                .exclude-select-wrap {
                    flex: 1 1 auto;
                    min-width: 0;
                }

                .incoterms-group .select2-container {
                    width: 100% !important;
                }

                .incoterms-group .select2-container--default .select2-selection--multiple {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: .25rem;
                    padding: .15rem .5rem !important;
                    min-height: 33px;
                    background: #fff;
                    border: 1px solid #e3e6ea;
                    border-radius: .6rem;
                    box-shadow: none;
                    transition: border-color .15s, box-shadow .15s;
                }

                .incoterms-group .select2-container--default.select2-container--focus .select2-selection--multiple,
                .incoterms-group .select2-container--default.select2-container--open .select2-selection--multiple {
                    border-color: #86b7fe;
                    box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .1);
                }

                /* di Select2 4.1 daftar pilihan & kolom ketik bersaudara: satukan dalam 1 baris flex */
                .incoterms-group .select2-selection--multiple .select2-selection__rendered {
                    display: contents !important;
                }

                .incoterms-group .select2-selection--multiple .select2-selection__choice {
                    display: inline-flex;
                    flex-direction: row-reverse;
                    align-items: center;
                    gap: .3rem;
                    margin: 0 !important;
                    padding: 0 .55rem !important;
                    border: 0 !important;
                    border-radius: 999px !important;
                    font-size: .72rem;
                    font-weight: 600;
                    line-height: 1.6;
                }

                .incoterms-group .select2-selection--multiple .select2-selection__choice__remove {
                    position: static !important;
                    float: none !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    border: 0 !important;
                    background: transparent !important;
                    font-size: .9rem;
                    line-height: 1;
                    color: inherit !important;
                    opacity: .55;
                }

                .incoterms-group .select2-selection--multiple .select2-selection__choice__remove:hover {
                    opacity: 1;
                }

                .incoterms-group .select2-search--inline {
                    flex: 1 1 24px;
                    min-width: 24px;
                    margin: 0 !important;
                    padding: 0;
                    float: none !important;
                }

                .incoterms-group .select2-search--inline .select2-search__field {
                    width: 100% !important;
                    margin: 0 !important;
                    padding: 0 .1rem;
                    font-size: .8rem;
                    height: 1.5rem;
                    line-height: 1.5rem;
                    text-align: left;
                }

                .incoterms-group.mode-exclude .select2-selection__choice {
                    background: #fdecee !important;
                    color: #c92a3a !important;
                }

                .incoterms-group.mode-only .select2-selection__choice {
                    background: #e7f1ff !important;
                    color: #0d6efd !important;
                }

                @media (max-width: 575.98px) {
                    .incoterms-group {
                        flex-wrap: wrap;
                        max-width: 100%;
                    }

                    .exclude-select-wrap {
                        flex-basis: 100%;
                    }
                }
            </style>

                <style>
                    /* ===== Filter bar ===== */
                    .fx {
                        --fx-accent: var(--bs-primary, #0d6efd);
                        --fx-accent-rgb: var(--bs-primary-rgb, 13, 110, 253);
                        --fx-line: var(--bs-border-color, #dee2e6);
                        --fx-muted: var(--bs-secondary-color, #6c757d);
                        --fx-surface: var(--bs-body-bg, #fff);
                        margin-bottom: 1rem;
                    }

                    .fx-top {
                        display: flex;
                        flex-wrap: wrap;
                        align-items: center;
                        gap: .6rem;
                    }

                    /* Pencarian */
                    .fx-search {
                        position: relative;
                        flex: 1 1 320px;
                        min-width: 0;
                    }

                    .fx-search-icon {
                        position: absolute;
                        left: 1rem;
                        top: 50%;
                        transform: translateY(-50%);
                        color: var(--fx-muted);
                        pointer-events: none;
                    }

                    .fx-search input {
                        width: 100%;
                        height: 2.6rem;
                        padding: 0 2.6rem 0 2.6rem;
                        border: 1px solid var(--fx-line);
                        border-radius: 999px;
                        background: var(--fx-surface);
                        color: var(--bs-body-color);
                        font-size: .9rem;
                        transition: border-color .15s ease, box-shadow .15s ease;
                    }

                    .fx-search input::placeholder {
                        color: var(--fx-muted);
                        opacity: .85;
                    }

                    .fx-search input:focus {
                        outline: 0;
                        border-color: rgba(var(--fx-accent-rgb), .55);
                        box-shadow: 0 0 0 .25rem rgba(var(--fx-accent-rgb), .12);
                    }

                    .fx-search.has-value input {
                        border-color: rgba(var(--fx-accent-rgb), .45);
                    }

                    .fx-search-clear {
                        position: absolute;
                        right: .45rem;
                        top: 50%;
                        transform: translateY(-50%);
                        display: none;
                        align-items: center;
                        justify-content: center;
                        width: 1.8rem;
                        height: 1.8rem;
                        padding: 0;
                        border: 0;
                        border-radius: 50%;
                        background: transparent;
                        color: var(--fx-muted);
                        font-size: .75rem;
                    }

                    .fx-search.has-value .fx-search-clear {
                        display: inline-flex;
                    }

                    .fx-search-clear:hover {
                        background: rgba(var(--fx-accent-rgb), .1);
                        color: var(--fx-accent);
                    }

                    /* Ringkasan + reset */
                    .fx-actions {
                        display: flex;
                        align-items: center;
                        gap: .6rem;
                    }

                    .fx-count {
                        display: none;
                        font-size: .8rem;
                        font-weight: 600;
                        color: var(--fx-accent);
                        white-space: nowrap;
                    }

                    .fx.has-active .fx-count {
                        display: inline;
                    }

                    .fx-reset {
                        display: inline-flex;
                        align-items: center;
                        gap: .4rem;
                        height: 2.6rem;
                        padding: 0 1.05rem;
                        border: 1px solid var(--fx-line);
                        border-radius: 999px;
                        background: var(--fx-surface);
                        color: var(--fx-muted);
                        font-size: .85rem;
                        font-weight: 500;
                        transition: color .15s ease, border-color .15s ease, background-color .15s ease;
                    }

                    .fx-reset:hover,
                    .fx.has-active .fx-reset {
                        color: var(--fx-accent);
                        border-color: rgba(var(--fx-accent-rgb), .45);
                    }

                    .fx-reset:hover {
                        background: rgba(var(--fx-accent-rgb), .06);
                    }

                    .fx-reset:focus-visible,
                    .fx-search-clear:focus-visible,
                    .fx-preset:focus-visible {
                        outline: 2px solid rgba(var(--fx-accent-rgb), .6);
                        outline-offset: 2px;
                    }

                    /* Chip filter */
                    .fx-chips {
                        display: flex;
                        flex-wrap: wrap;
                        gap: .5rem;
                        margin-top: .7rem;
                    }

                    .fx-chip {
                        position: relative;
                        display: inline-flex;
                        align-items: center;
                        gap: .5rem;
                        height: 2.3rem;
                        padding: 0 .4rem 0 .85rem;
                        border: 1px solid var(--fx-line);
                        border-radius: 999px;
                        background: var(--fx-surface);
                        color: var(--bs-body-color);
                        transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
                    }

                    .fx-chip:hover {
                        border-color: rgba(var(--fx-accent-rgb), .4);
                    }

                    .fx-chip:focus-within {
                        border-color: rgba(var(--fx-accent-rgb), .6);
                        box-shadow: 0 0 0 .22rem rgba(var(--fx-accent-rgb), .12);
                    }

                    .fx-chip>i {
                        color: var(--fx-muted);
                        font-size: .95rem;
                        line-height: 1;
                    }

                    .fx-chip label {
                        margin: 0;
                        font-size: .8rem;
                        color: var(--fx-muted);
                        white-space: nowrap;
                        cursor: pointer;
                    }

                    .fx-chip select,
                    .fx-chip input[type="text"] {
                        height: 100%;
                        max-width: 11.5rem;
                        padding: 0 1.4rem 0 .1rem;
                        border: 0;
                        outline: 0;
                        box-shadow: none;
                        background-color: transparent;
                        color: var(--bs-body-color);
                        font-size: .85rem;
                        font-weight: 600;
                        text-overflow: ellipsis;
                        cursor: pointer;
                    }

                    .fx-chip select {
                        -webkit-appearance: none;
                        appearance: none;
                        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%238a93a3' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.6' d='m4 6 4 4 4-4'/%3E%3C/svg%3E");
                        background-repeat: no-repeat;
                        background-position: right .3rem center;
                        background-size: .8rem;
                    }

                    .fx-chip select option {
                        color: var(--bs-body-color);
                        background: var(--fx-surface);
                        font-weight: 400;
                    }

                    .fx-chip input[type="text"]::placeholder {
                        color: var(--fx-muted);
                        font-weight: 400;
                    }

                    .fx-chip.is-active {
                        background: rgba(var(--fx-accent-rgb), .08);
                        border-color: rgba(var(--fx-accent-rgb), .45);
                    }

                    .fx-chip.is-active>i,
                    .fx-chip.is-active label {
                        color: var(--fx-accent);
                    }

                    .fx-sep {
                        align-self: center;
                        width: 1px;
                        height: 1.1rem;
                        background: var(--fx-line);
                    }

                    .fx-chip.is-active .fx-sep {
                        background: rgba(var(--fx-accent-rgb), .3);
                    }

                    /* Rentang tanggal */
                    .date-range-wrapper {
                        position: relative;
                        display: flex;
                        align-items: center;
                        height: 100%;
                    }

                    .fx-chip-date input[type="text"] {
                        width: 10.5rem;
                        padding-right: .6rem;
                    }

                    .date-range-panel {
                        display: none;
                        position: absolute;
                        top: calc(100% + 10px);
                        left: 0;
                        z-index: 1050;
                        width: 270px;
                        padding: 14px;
                        background: var(--fx-surface);
                        border: 1px solid var(--fx-line);
                        border-radius: 1rem;
                        box-shadow: 0 .75rem 2rem rgba(20, 20, 43, .14);
                    }

                    .date-range-panel.show {
                        display: block;
                        animation: fxPop .14s ease-out;
                    }

                    @keyframes fxPop {
                        from {
                            opacity: 0;
                            transform: translateY(-4px);
                        }

                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }

                    .fx-presets {
                        display: flex;
                        flex-wrap: wrap;
                        gap: .35rem;
                        margin-bottom: .75rem;
                    }

                    .fx-preset {
                        padding: .25rem .65rem;
                        border: 1px solid var(--fx-line);
                        border-radius: 999px;
                        background: transparent;
                        color: var(--bs-body-color);
                        font-size: .76rem;
                        transition: border-color .15s ease, background-color .15s ease, color .15s ease;
                    }

                    .fx-preset:hover {
                        border-color: rgba(var(--fx-accent-rgb), .5);
                        background: rgba(var(--fx-accent-rgb), .08);
                        color: var(--fx-accent);
                    }

                    /* Banner filter dari dashboard */
                    .fx-banner {
                        display: flex;
                        align-items: center;
                        gap: .6rem;
                        margin-bottom: .9rem;
                        padding: .6rem .6rem .6rem .9rem;
                        border: 1px solid rgba(var(--fx-accent-rgb), .3);
                        border-radius: .85rem;
                        background: rgba(var(--fx-accent-rgb), .07);
                        color: var(--bs-body-color);
                        font-size: .86rem;
                        white-space: normal;
                    }

                    .fx-banner>i {
                        color: var(--fx-accent);
                        font-size: 1.05rem;
                    }

                    .fx-banner>span {
                        flex: 1;
                    }

                    .fx-banner-close {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        width: 1.7rem;
                        height: 1.7rem;
                        padding: 0;
                        border: 0;
                        border-radius: 50%;
                        background: transparent;
                        color: var(--fx-muted);
                        font-size: .72rem;
                    }

                    .fx-banner-close:hover {
                        background: rgba(var(--fx-accent-rgb), .14);
                        color: var(--fx-accent);
                    }

                    @media (max-width: 575.98px) {
                        .fx-actions {
                            width: 100%;
                            justify-content: space-between;
                        }

                        .fx-chip-date {
                            flex: 1 1 100%;
                        }

                        .fx-chip-date .date-range-wrapper {
                            flex: 1;
                        }

                        .fx-chip-date input[type="text"] {
                            width: 100%;
                        }

                        .date-range-panel {
                            left: -3rem;
                            right: 0;
                            width: auto;
                            min-width: 260px;
                        }
                    }

                    @media (prefers-reduced-motion: reduce) {

                        .fx *,
                        .date-range-panel.show {
                            transition: none !important;
                            animation: none !important;
                        }
                    }

                    /* Select2 (searchable) di dalam chip */
                    .fx-chip .select2-container {
                        flex: 1 1 auto;
                        min-width: 8.5rem;
                        max-width: 13rem;
                        width: auto !important;
                    }

                    .fx-chip .select2-container--default .select2-selection--single {
                        display: flex;
                        align-items: center;
                        height: 100%;
                        min-height: 2.1rem;
                        border: 0;
                        background: transparent;
                        box-shadow: none;
                    }

                    .fx-chip .select2-container--default .select2-selection--single .select2-selection__rendered {
                        padding: 0 1.3rem 0 .1rem !important;
                        font-size: .85rem;
                        font-weight: 600;
                        line-height: 1.5rem !important;
                        color: var(--bs-body-color);
                    }

                    .fx-chip .select2-container--default .select2-selection--single .select2-selection__arrow {
                        top: 0 !important;
                        right: 0 !important;
                        height: 100% !important;
                    }
                </style>


            @if ($activeFilter === 'low_stock')
                <div class="fx-banner" id="activeFilterBanner" role="status">
                    <i class="bx bx-filter-alt"></i>
                    <span>Menampilkan item dengan stok di bawah ambang batas.</span>
                    <button type="button" class="fx-banner-close" id="clearActiveFilterBtn"
                        aria-label="Hapus filter"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

                <div class="fx" id="filterBar">

                    <div class="fx-top">

                        <!-- Pencarian -->
                        <div class="fx-search">
                            <i class="bi bi-search fx-search-icon"></i>
                            <input type="text" id="customSearch" autocomplete="off"
                                placeholder="Cari kode, nama barang, atau lokasi" aria-label="Cari">
                            <button type="button" class="fx-search-clear" id="customSearchClear"
                                aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></button>
                        </div>

                        <div class="fx-actions">
                            <span class="fx-count" id="filterCount" aria-live="polite"></span>
                            <button type="button" class="fx-reset" id="btnResetFilter" title="Kembalikan semua filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Reset</span>
                            </button>
                        </div>

                    </div>

                    <div class="fx-chips">

                        <!-- Lokasi -->
                        <div class="fx-chip">
                            <i class="bi bi-geo-alt"></i>
                            <label for="filterLocation">Lokasi</label>
                            {{-- Pilihan lokasi dimuat per pencarian lewat AJAX (cepat walau lokasi ribuan) --}}
                            <select id="filterLocation">
                                <option value=""></option>
                            </select>
                        </div>

                        <!-- Vendor -->
                        <div class="fx-chip">
                            <i class="bi bi-building"></i>
                            <label for="filterVendor">Vendor</label>
                            <select id="filterVendor">
                                <option value="">Semua Vendor</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                <!-- Filter Incoterms: Kecualikan / Hanya -->
                <div class="exclude-row">
                    <span class="filter-label">
                        <i class="bi bi-funnel"></i> Incoterms
                    </span>

                    <div class="incoterms-group mode-exclude" id="incotermsGroup">
                        <select id="incotermsMode" class="form-select" title="Mode filter incoterms">
                            <option value="exclude">Kecualikan</option>
                            <option value="only">Hanya</option>
                        </select>

                        <div class="inc-seg" role="group" aria-label="Mode filter incoterms">
                            <button type="button" data-mode="exclude" class="active">Kecualikan</button>
                            <button type="button" data-mode="only">Hanya</button>
                        </div>

                        <div class="exclude-select-wrap">
                            <select id="filterIncoterms" multiple>
                                @foreach ($incoterms as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                </div>


            <table class="table table-bordered" id="locationStock">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAll"></th>
                        <th>No</th>
                        <th>Item Code Internal</th>
                        <th>Nama Barang</th>
                        <th>Deskripsi</th>
                        <th>Vendor</th>
                        <th>Incoterms</th>
                        <th>Lokasi / Lot / Qty</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody></tbody>
            </table>


            <div class="mb-3 d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2" id="tableFooter">
                <div class="d-flex align-items-center gap-2" id="lengthWrapper">
                    <span>Tampilkan</span>
                    <select id="customLength" class="form-select form-select-sm" style="width:80px">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span>data</span>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade modal-aesthetic" id="editLocationStockModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content">

                <form id="editLocationStockForm" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="modal-header as-hero">
                        <div class="d-flex align-items-center gap-3">
                            <div class="as-hero-icon"><i class="bx bx-edit"></i></div>
                            <div>
                                <h4 class="mb-0 fw-bold">Edit Stok Barang</h4>
                                <small>Ubah lokasi penyimpanan & jumlah stok barang.</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body as-body">

                        <div class="card shadow border-0 rounded-4">

                            {{-- ================= BARANG ================= --}}
                            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">

                                <h5 class="fw-bold mb-0">
                                    <i class="bx bx-package text-primary me-2"></i>
                                    Barang
                                </h5>

                                <small class="text-muted">
                                    Barang tidak dapat diubah, hanya lokasi & qty.
                                </small>

                            </div>


                            <div class="card-body px-4 pb-4">

                                {{-- ================= INFO BARANG ================= --}}
                                <div class="p-3 bg-light rounded-3 small">

                                    <div class="row g-3">

                                        <div class="col-md-4">

                                            <span class="text-muted d-block mb-1">
                                                Kode Internal
                                            </span>

                                            <span class="fw-semibold" id="edit_item_code_internal">
                                            </span>

                                        </div>


                                        <div class="col-md-4">

                                            <span class="text-muted d-block mb-1">
                                                Nama
                                            </span>

                                            <span class="fw-semibold" id="edit_item_name">
                                            </span>

                                        </div>


                                        <div class="col-md-4">

                                            <span class="text-muted d-block mb-1">
                                                Vendor
                                            </span>

                                            <span class="fw-semibold" id="edit_item_vendor">
                                            </span>

                                        </div>

                                    </div>

                                </div>


                                {{-- ================= PEMISAH ================= --}}
                                <hr class="my-4">


                                {{-- ================= LOKASI ================= --}}
                                <div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">

                                        <div>

                                            <h5 class="fw-bold mb-0">
                                                <i class="bx bx-map text-success me-2"></i>
                                                Lokasi Penyimpanan
                                            </h5>

                                            <small class="text-muted">
                                                Tambahkan satu atau lebih lokasi penyimpanan.
                                            </small>

                                        </div>


                                        <button type="button" id="btnEditLocation"
                                            class="as-pill-btn">

                                            <i class="bx bx-plus"></i>
                                            Tambah Lokasi

                                        </button>

                                    </div>


                                    {{-- ================= LOCATION CONTAINER ================= --}}
                                    <div class="row g-2 mb-2 fw-semibold small text-secondary">
                                        <div class="col-5">Lokasi</div>
                                        <div class="col-3">Lot <span class="fw-normal text-muted">(opsional)</span></div>
                                        <div class="col-2">Qty</div>
                                        <div class="col-2 text-center">Aksi</div>
                                    </div>
                                    <div id="editLocationContainer" class="loc-editor"></div>
                                    
                                    <small class="text-muted d-block mt-2">
                                        <i class="bx bx-info-circle"></i>
                                        Satu lokasi bisa punya beberapa lot: klik tombol <b>+</b> pada baris lokasi tersebut.
                                        Tombol <b>Tambah Lokasi</b> di atas hanya untuk lokasi yang berbeda. Kosongkan Lot jika
                                        barang tidak dikelola per lot.
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer as-footer">

                        <button type="button" class="as-btn-cancel" data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="submit" class="as-btn-save">

                            <i class="bx bx-save me-1"></i>

                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </div>

        </div>


    </div>




    {{-- ================= MODAL PINDAHKAN BARANG (sama seperti Scan Lokasi) ================= --}}
    <div class="modal fade" id="moveStockModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="d-flex flex-column overflow-hidden" style="background:#f5f6fb">

                    <div class="as-hero flex-shrink-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-3">
                                <div class="as-hero-icon"><i class="bx bx-transfer-alt"></i></div>
                                <div>
                                    <h4 class="mb-0 fw-bold">Pindahkan Barang</h4>
                                    <small>Pindahkan stok barang ke lokasi lain.</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                    </div>

                    <div class="as-body flex-grow-1 overflow-auto">

                        <div id="moveStockAlert" class="as-alert d-none"></div>

                        <div class="as-summary">
                            <div>
                                <div class="fw-bold" id="moveStockItemName">-</div>
                                <div class="mt-2 d-flex align-items-center gap-2 flex-wrap">
                                    <span class="as-chip as-chip-gray"><i class="bx bx-map-pin me-1"></i><span id="moveStockFromName">0 asal dipilih</span></span>
                                    <i class="bx bx-right-arrow-alt text-muted"></i>
                                    <span class="as-chip as-chip-indigo">Lokasi Tujuan</span>
                                </div>
                            </div>
                            <span class="as-qty"><span id="moveStockAvail">0</span> dipindah</span>
                        </div>

                        <div class="as-card mb-3">
                            <div class="as-card-title">
                                <div class="as-card-icon is-pink"><i class="bx bx-transfer-alt"></i></div>
                                <div>
                                    <strong>Detail Perpindahan</strong>
                                    <small>Pilih asal, isi jumlah, lalu pilih atau scan lokasi tujuan.</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="as-label">Asal (lokasi &amp; lot) - bisa pilih lebih dari satu</label>
                                    <select id="moveStockSource" multiple placeholder="Pilih lokasi &amp; lot asal..."></select>
                                </div>

                                <div class="col-12 d-none" id="moveStockQtyWrap">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="as-label mb-0">Qty dipindah</label>
                                        <button type="button" class="as-pill-btn" id="btnMoveStockAll">Pindahkan semua</button>
                                    </div>
                                    <div id="moveStockQtyList"></div>
                                </div>

                                <div class="col-12">
                                    <label class="as-label">Pindahkan ke</label>
                                    <div class="btn-group w-100" role="group" id="moveModeGroup">
                                        <input type="radio" class="btn-check" name="moveMode" id="moveModeStock" value="stock" checked>
                                        <label class="btn btn-outline-primary btn-sm" for="moveModeStock"><i class="bx bx-map-pin me-1"></i>Lokasi gudang</label>
                                        <input type="radio" class="btn-check" name="moveMode" id="moveModeStaging" value="staging">
                                        <label class="btn btn-outline-primary btn-sm" for="moveModeStaging"><i class="bx bx-package me-1"></i>Staging In</label>
                                    </div>
                                </div>

                                <div class="col-12" id="moveTargetStockWrap">
                                    <label class="as-label">Lokasi Tujuan</label>
                                    <div class="d-flex gap-2 align-items-start">
                                        <div class="flex-grow-1" style="min-width:0;">
                                            <select id="moveStockTarget" placeholder="Cari kode / nama lokasi..."></select>
                                        </div>
                                        <button type="button" class="as-cam-btn" id="btnMoveStockCam" title="Scan barcode lokasi">
                                            <i class="bx bx-camera"></i>
                                        </button>
                                    </div>
                                    <small class="as-help">Ketik untuk mencari, atau scan barcode lokasi dengan kamera.</small>
                                    <div id="moveStockScanStatus" class="as-scan-status d-none"></div>
                                </div>

                                <div class="col-12 d-none" id="moveTargetStagingWrap">
                                    <label class="as-label">Lokasi di Staging In <span class="fw-normal text-muted">(opsional)</span></label>
                                    <select id="moveStagingLocation" class="as-input">
                                        <option value="">- Kosongkan -</option>
                                        @foreach (\App\Models\StagingIn::LOCATIONS as $stLoc)
                                            <option value="{{ $stLoc }}">{{ $stLoc }}</option>
                                        @endforeach
                                    </select>
                                    <small class="as-help">Stok keluar dari gudang dan masuk sebagai baris baru di Staging In. Qty harus bilangan bulat; lot asal dicatat di catatan.</small>
                                </div>
                            </div>

                            <div id="moveStockCamWrap" class="d-none text-center mt-4">
                                <div class="d-flex justify-content-center">
                                    <div class="scanner-box" style="max-width:220px;">
                                        <div id="moveStockReader"></div>
                                        <div class="scanner-corner tl"></div>
                                        <div class="scanner-corner tr"></div>
                                        <div class="scanner-corner bl"></div>
                                        <div class="scanner-corner br"></div>
                                    </div>
                                </div>
                                <small class="as-help">Arahkan kamera ke barcode lokasi tujuan</small>
                            </div>
                        </div>
                    </div>

                    <div class="as-footer flex-shrink-0">
                        <button type="button" class="as-btn-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="as-btn-save" id="btnConfirmMoveStock">
                            <i class="bx bx-transfer-alt me-1"></i> Pindahkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            let table;
            // Filter yang datang dari URL (mis. link notifikasi dashboard
            // ?filter=low_stock).
            let activeUrlFilter = new URLSearchParams(window.location.search).get('filter') || '';

            $(document).ready(function() {

                // Select2
                // Lokasi: daftar dimuat per pencarian (maks. 30 hasil) supaya dropdown langsung terbuka
                // walau jumlah lokasi sangat banyak. Tanpa ketikan, tampil 30 lokasi pertama.
                $('#filterLocation').select2({
                    width: '100%',
                    placeholder: 'Semua Lokasi',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('scan.location.options') }}",
                        dataType: 'json',
                        delay: 250,
                        cache: true,
                        data: function(params) {
                            return {
                                q: params.term || ''
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.map(function(l) {
                                    return {
                                        id: l.id,
                                        text: l.label
                                    };
                                })
                            };
                        }
                    }
                });

                $('#filterIncoterms').select2({
                    width: '100%',
                    placeholder: 'Semua incoterms',
                    closeOnSelect: false
                });

                // Nilai filter incoterms: mode (exclude/only) + daftar incoterms
                function getIncotermsFilter() {
                    return {
                        mode: $('#incotermsMode').val() === 'only' ? 'only' : 'exclude',
                        values: $('#filterIncoterms').val() || []
                    };
                }

                function syncIncotermsRowMode() {
                    let isOnly = $('#incotermsMode').val() === 'only';
                    $('#incotermsGroup')
                        .toggleClass('mode-only', isOnly)
                        .toggleClass('mode-exclude', !isOnly);
                    $('#incotermsGroup .inc-seg button').each(function() {
                        $(this).toggleClass('active', $(this).data('mode') === (isOnly ? 'only' : 'exclude'));
                    });
                }

                $('#incotermsGroup .inc-seg button').on('click', function() {
                    $('#incotermsMode').val($(this).data('mode')).trigger('change');
                });

                $('#filterVendor').select2({
                    width: '100%'
                });

                // DataTable
                table = $('#locationStock').DataTable({

                    dom: 'rtip',

                    processing: true,
                    serverSide: true,
                    scrollX: true,
                    autoWidth: false,

                    ajax: {
                        url: "{{ route('location-stock.data') }}",

                        data: function(d) {
                            d.location_id = $('#filterLocation').val();
                            d.vendor_id = $('#filterVendor').val();
                            let inc = getIncotermsFilter();
                            d.incoterms_mode = inc.mode;
                            d.incoterms = inc.values;
                            d.filter = activeUrlFilter;
                        }
                    },

                    columns: [{
                            data: 'checkbox',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'DT_RowIndex',
                            searchable: false,
                            orderable: false
                        },
                        {
                            data: 'item_code_internal'
                        },
                        {
                            data: 'name'
                        },
                        {
                            data: 'description'
                        },
                        {
                            data: 'vendor'
                        },
                        {
                            data: 'incoterms'
                        },
                        {
                            data: 'locations_qty',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            orderable: false,
                            searchable: false
                        }


                    ],
                    scrollX: true,
                    autoWidth: false,

                    columnDefs: [{
                        targets: 3,
                        width: "250px",
                        className: "text-wrap"
                    }, {
                        targets: 4,
                        width: "250px",
                        className: "text-wrap"
                    }],
                })

                $('#customSearch').on('input', function() {
                    table.search(this.value).draw();
                });

                $('#customLength').change(function() {

                    table.page.len($(this).val()).draw();

                })

                // Update URL export
                function updateExportUrl() {

                    let locationId = $('#filterLocation').val();
                    let vendorId = $('#filterVendor').val();
                    let inc = getIncotermsFilter();
                    let search = $('#customSearch').val().trim();

                    let url = new URL("{{ route('location-stock.export') }}");

                    if (locationId) {
                        url.searchParams.set('location_id', locationId);
                    }
                    if (vendorId) {
                        url.searchParams.set('vendor_id', vendorId);
                    }
                    if (inc.values.length) {
                        url.searchParams.set('incoterms_mode', inc.mode);
                        inc.values.forEach(function(v) {
                            url.searchParams.append('incoterms[]', v);
                        });
                    }
                    if (search) url.searchParams.append('search', search);

                    $('#exportBtn').attr('href', url.toString());
                }

                $('#filterLocation').change(function() {

                    activeUrlFilter = '';
                    window.history.replaceState({}, '', window.location.pathname);
                    $('#activeFilterBanner').remove();

                    table.ajax.reload();

                    updateExportUrl();

                });

                $('#incotermsMode').change(syncIncotermsRowMode);

                $('#filterVendor, #filterIncoterms, #incotermsMode').change(function() {

                    activeUrlFilter = '';
                    window.history.replaceState({}, '', window.location.pathname);
                    $('#activeFilterBanner').remove();

                    table.ajax.reload();

                    updateExportUrl();

                });

                $('#clearActiveFilterBtn').on('click', function() {
                    activeUrlFilter = '';
                    window.history.replaceState({}, '', window.location.pathname);
                    $('#activeFilterBanner').remove();
                    table.ajax.reload();
                });

                $('#customSearch').on('keyup input', updateExportUrl);

                // Reset filter
                $('#btnResetFilter').click(function() {

                    $('#filterLocation').val(null).trigger('change');
                    $('#filterVendor').val(null).trigger('change');
                    $('#incotermsMode').val('exclude');
                    syncIncotermsRowMode();
                    $('#filterIncoterms').val(null).trigger('change');
                    $('#customSearch').val('');

                    table.search('').draw();

                    updateExportUrl();

                });

                // Inisialisasi pertama
                updateExportUrl();

                $('#formLocationStock').submit(function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: "{{ route('location-stock.store') }}",
                        method: "POST",
                        data: $(this).serialize(),
                        success: function(response) {
                            $('#addLocationStockModal').modal('hide');
                            table.ajax.reload(null, false);
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: response.message,
                                timer: 2000,
                                showConfirmButton: false,
                                didOpen: () => {
                                    document.querySelector('.swal2-container').style
                                        .zIndex = '9999999'
                                }
                            });
                        },
                        error: function(xhr) {

                            let message = 'Terjadi kesalahan.';

                            if (xhr.status === 422) {
                                message = Object.values(xhr.responseJSON.errors)[0][0];
                            } else if (xhr.responseJSON?.message) {
                                message = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: message,
                                didOpen: () => {
                                    document.querySelector('.swal2-container').style
                                        .zIndex = '9999999';
                                }
                            });

                        }
                    })
                })

            });
        </script>

        <script>
            document.getElementById('excelLocationStockFile').addEventListener('change', function() {
                if (this.files.length) {
                    document.getElementById('locationStockFileName').textContent = this.files[0].name;
                    document.getElementById('selectedLocationStockFile').style.display = 'block';
                }
            });

            (function() {
                const dropZone = document.querySelector('#importLocationStockModal .upload-box');
                const fileInput = document.getElementById('excelLocationStockFile');
                const fileName = document.getElementById('locationStockFileName');
                const selectedFile = document.getElementById('selectedLocationStockFile');

                function showFile(file) {
                    fileName.textContent = file.name;
                    selectedFile.style.display = 'block';
                }

                dropZone.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.classList.add('dragover');
                });

                dropZone.addEventListener('dragleave', function() {
                    this.classList.remove('dragover');
                });

                dropZone.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.classList.remove('dragover');

                    if (e.dataTransfer.files.length) {
                        fileInput.files = e.dataTransfer.files;
                        showFile(e.dataTransfer.files[0]);
                    }
                });
            })();
        </script>

        <style>
            .upload-box {
                cursor: pointer;
            }

            .upload-box:hover .border {
                border-color: #0d6efd !important;
            }

            .upload-box.dragover .border {
                border-color: #0d6efd !important;
                background-color: rgba(13, 110, 253, .05);
            }
        </style>

        <style>
            .select2-container--default .select2-selection--single {
                height: 30px !important;
                border: 1 px solid #ced4da;
                border-radius: .25rem;
                min-width: 140px;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 29px !important;
                padding-left: .5rem;
                font-size: .800rem;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 29px !important;
            }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            .dt-layout-row {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .dt-top {
                gap: 12px;
            }

            @media (max-width:991.98px) {

                .dt-top {
                    justify-content: center !important;
                    text-align: center;
                }

                .dt-top .dt-length,
                .dt-top .dt-search {
                    width: 100%;
                    display: flex;
                    justify-content: center;
                }

                .dt-top .dt-length label,
                .dt-top .dt-search label {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: .5rem;
                }

                .dt-top .dt-search input {
                    width: 220px;
                }

            }

            .dt-right {
                display: flex;
                justify-content: flex-end;
            }

            @media (max-width: 767.98px) {
                .dt-right {
                    justify-content: center;
                    width: 100%;
                    margin-top: .5rem;
                }
            }
        </style>

        <style>
            #locationStock {
                min-width: 1200px;
            }

            #locationStock th,
            #locationStock td {
                padding: 12px 16px;
                vertical-align: middle;
            }

            /* Kolom ke-8 = Lokasi / Lot / Qty */
            #locationStock th:nth-child(8),
            #locationStock td:nth-child(8) {
                min-width: 210px;
                white-space: normal;
                word-break: break-word;
            }

            #locationStock th:not(:nth-child(8)),
            #locationStock td:not(:nth-child(8)) {
                white-space: nowrap;
            }

            /* ===== Kolom Lokasi / Lot / Qty ===== */
            #locationStock .ls-wrap {
                display: flex;
                flex-direction: column;
                gap: .4rem;
                min-width: 190px;
            }

            #locationStock .ls-loc {
                background: #fff;
                border: 1px solid #e6e9f2;
                border-radius: .8rem;
                overflow: hidden;
            }

            #locationStock .ls-loc-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .5rem;
                padding: .3rem .6rem;
                background: #eef0ff;
            }

            #locationStock .ls-loc-name {
                display: inline-flex;
                align-items: center;
                gap: .4rem;
                font-size: .78rem;
                font-weight: 700;
                letter-spacing: .02em;
                color: #3b3f8f;
            }

            #locationStock .ls-loc-name i {
                font-size: 1rem;
                color: #4f46e5;
            }

            #locationStock .ls-loc-total {
                font-size: .7rem;
                font-weight: 600;
                color: #6b73a6;
                white-space: nowrap;
            }

            #locationStock .ls-loc-total b {
                color: #3b3f8f;
                font-size: .78rem;
            }

            #locationStock .ls-lots {
                padding: .1rem .6rem;
            }

            #locationStock .ls-lot-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .6rem;
                padding: .3rem 0;
            }

            #locationStock .ls-lot-row+.ls-lot-row {
                border-top: 1px dashed #e3e6f3;
            }

            #locationStock .ls-lot {
                display: inline-flex;
                align-items: center;
                gap: .3rem;
                max-width: 105px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                padding: .15rem .6rem;
                border-radius: 50rem;
                font-size: .72rem;
                font-weight: 600;
            }

            #locationStock .ls-lot i {
                font-size: .85rem;
            }

            #locationStock .ls-lot--has {
                color: #4f46e5;
                background: #f3f4ff;
                border: 1px solid #d9dcf7;
            }

            #locationStock .ls-lot--none {
                color: #8a93a8;
                background: transparent;
                border: 1px dashed #cfd4e6;
            }

            #locationStock .ls-qty {
                min-width: 2.6rem;
                padding: .15rem .6rem;
                border-radius: .55rem;
                text-align: center;
                font-size: .82rem;
                font-weight: 700;
                font-variant-numeric: tabular-nums;
            }

            #locationStock .ls-qty--ok {
                color: #146c43;
                background: #e7f6ee;
            }

            #locationStock .ls-qty--low {
                color: #997404;
                background: #fff3cd;
            }

            #locationStock .ls-qty--zero {
                color: #c0213f;
                background: #fde8ec;
            }
        </style>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: @json(session('success')),
                        showConfirmButton: false,
                        timer: 2000,
                        didOpen: () => {
                            document.querySelector('.swal2-container').style.zIndex = '9999999';
                        }
                    });
                });
            </script>
        @endif
        @if ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: @json($errors->first()),
                        showConfirmButton: false,
                        timer: 3000,
                        didOpen: () => {
                            document.querySelector('.swal2-container').style.zIndex = '9999999';
                        }
                    });
                });
            </script>
        @endif

        @if (session('deleted'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: @json(session('deleted')),
                        showConfirmButton: false,
                        timer: 2000,
                        didOpen: () => {
                            document.querySelector('.swal2-container').style.zIndex = '9999999';
                        }
                    });
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Import Gagal',
                        html: `{!! nl2br(e(session('error'))) !!}`,
                        width: '500px',
                        confirmButtonText: 'OK',
                        didOpen: () => {
                            document.querySelector('.swal2-container').style.zIndex = '9999999';
                        }
                    });
                });
            </script>
        @endif

        <script>
            let selectedLocationStockIds = new Set();

            function toggleBulkActionBar() {
                $('#selectedCount').text(selectedLocationStockIds.size);
                $('#btnBulkDelete').toggleClass('d-none', selectedLocationStockIds.size === 0);
            }

            function resetLocationStockSelection() {
                selectedLocationStockIds.clear();
                $('#checkAll').prop('checked', false);
                toggleBulkActionBar();
            }

            $(document).on('change', '.row-checkbox', function() {
                let id = $(this).val();

                if (this.checked) {
                    selectedLocationStockIds.add(id);
                } else {
                    selectedLocationStockIds.delete(id);
                }

                toggleBulkActionBar();
            });

            $(document).on('change', '#checkAll', function() {
                let checked = this.checked;

                $('.row-checkbox').prop('checked', checked).each(function() {
                    let id = $(this).val();

                    if (checked) {
                        selectedLocationStockIds.add(id);
                    } else {
                        selectedLocationStockIds.delete(id);
                    }
                });

                toggleBulkActionBar();
            });

            $('#locationStock').on('draw.dt', function() {
                resetLocationStockSelection();
            });

            $('#btnBulkDelete').on('click', function() {

                if (selectedLocationStockIds.size === 0) return;

                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Data stok?',
                    html: `Yakin mau menghapus <b>${selectedLocationStockIds.size}</b> data stok terpilih?<br><small class="text-muted">Tindakan ini permanen dan tidak bisa dibatalkan.</small>`,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {

                    if (!result.isConfirmed) return;

                    $('#btnBulkDelete').prop('disabled', true);

                    $.ajax({
                        complete: function() {
                            $('#btnBulkDelete').prop('disabled', false);
                        },
                        url: "{{ route('location-stock.bulk-destroy') }}",
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: Array.from(selectedLocationStockIds)
                        },

                        success: function(res) {

                            table.ajax.reload(null, false);
                            resetLocationStockSelection();

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: res.message,
                                showConfirmButton: false,
                                timer: 3500,
                                timerProgressBar: true,
                                background: '#fff',
                                color: '#566a7f',
                                didOpen: () => {
                                    document.querySelector('.swal2-container').style
                                        .zIndex =
                                        '9999999';
                                }
                            });

                        },

                        error: function(xhr) {

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Menghapus Data',
                                text: (xhr.responseJSON && xhr.responseJSON.message) ||
                                    'Terjadi kesalahan saat menghapus data.'
                            });

                        }

                    });

                });

            });
        </script>

        <script>
            $(document).on('submit', '.form-hapus', function(e) {

                e.preventDefault();

                let form = this;

                Swal.fire({
                    title: 'Hapus Data?',
                    text: 'Data yang dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    confirmButtonColor: '#d33',
                    cancelButtonText: 'Batal'
                }).then((result) => {

                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: $(form).attr('action'),
                        type: 'POST',
                        data: $(form).serialize(),

                        success: function(res) {

                            table.ajax.reload(null, false);

                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: res.message,
                                timer: 2000,
                                showConfirmButton: false,
                                didOpen: () => {
                                    document.querySelector('.swal2-container').style
                                        .zIndex =
                                        '9999999';
                                }
                            });

                        },

                        error: function(xhr) {

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan.'
                            });

                        }

                    });

                });

            });
        </script>

        <script>
            // ================= SHARED STATE — HANYA SATU KALI UNTUK SELURUH HALAMAN =================
            let allLocations = [
                @foreach ($locations as $location)
                    "{{ $location->location_name }}",
                @endforeach
            ];

            function addGlobalLocation(name) {
                if (!name) return;
                if (!allLocations.includes(name)) {
                    allLocations.push(name);
                }

                $('.edit-location-select, .location-select').each(function() {
                    if (this.tomselect && !this.tomselect.options[name]) {
                        this.tomselect.addOption({
                            value: name,
                            text: name
                        });
                    }
                });
            }
            // ==========================================================================================


            // ================================= TOMSELECT PILIH BARANG (ADD) =================================
            let itemTomSelect;

            document.addEventListener('DOMContentLoaded', function() {

                itemTomSelect = new TomSelect('#itemSelect', {
                    valueField: 'id',
                    labelField: 'text',
                    searchField: 'text',

                    create: false,
                    maxOptions: 20,
                    placeholder: 'Cari kode / nama barang...',

                    load: function(query, callback) {

                        fetch(
                                `{{ route('location-stock.search-item') }}?q=${encodeURIComponent(query)}&_=${Date.now()}`
                            )
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Request gagal');
                                }

                                return response.json();
                            })
                            .then(json => {
                                callback(json);
                            })
                            .catch(error => {
                                console.error('Search item error:', error);
                                callback();
                            });
                    },

                    shouldLoad: function(query) {
                        return query.length === 0 || query.length >= 2;
                    },

                    onFocus: function() {
                        // Kalau belum ada item, load ulang
                        if (this.options && Object.keys(this.options).length === 0) {
                            this.load('');
                        }
                    }
                });


                // ==========================================================
                // SETIAP MODAL DIBUK
                // ==========================================================

                document
                    .getElementById('locationStockModal')
                    .addEventListener('shown.bs.modal', function() {

                        // Bersihkan value sebelumnya
                        itemTomSelect.clear();

                        // Bersihkan option lama
                        itemTomSelect.clearOptions();

                        // Bersihkan cache pencarian Tom Select
                        if (typeof itemTomSelect.clearCache === 'function') {
                            itemTomSelect.clearCache();
                        }

                        // Load ulang daftar item
                        itemTomSelect.load('');
                    });

            });

            // ================================= EDITOR LOKASI + LOT (TAMBAH & EDIT) =================================
            // Satu baris = satu lot. Baris pertama dalam satu kelompok memegang pilihan
            // lokasi; baris berikutnya (lot tambahan) otomatis memakai lokasi yang sama.
            // Payload ke server tetap flat: locations[k][location|lot|quantity],
            // jadi controller tidak perlu diubah.

            function escAttr(v) {
                return String(v === null || v === undefined ? '' : v)
                    .replace(/&/g, '&amp;')
                    .replace(/"/g, '&quot;')
                    .replace(/</g, '&lt;');
            }

            function initLocSelect(element) {

                if (element.tomselect) return;

                new TomSelect(element, {
                    create: true,
                    persist: false,
                    createOnBlur: true,
                    allowEmptyOption: true,
                    placeholder: "Pilih atau ketik lokasi...",
                    dropdownDirection: "up",

                    onOptionAdd: function(value, data) {
                        addGlobalLocation(value);
                    }
                });

                allLocations.forEach(function(loc) {
                    if (!element.tomselect.options[loc]) {
                        element.tomselect.addOption({
                            value: loc,
                            text: loc
                        });
                    }
                });
            }

            function locToast(icon, title) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: icon,
                    title: title,
                    showConfirmButton: false,
                    timer: 2500,
                    didOpen: () => {
                        document.querySelector('.swal2-container').style.zIndex = '9999999';
                    }
                });
            }

            function locRowHtml(lot, qty) {
                return `
    <div class="row g-2 align-items-center location-item mt-2 loc-row">
        <input type="hidden" class="loc-hidden-loc">
        <div class="col-5 loc-cell"></div>
        <div class="col-3">
            <input type="text" class="form-control form-control-sm loc-lot"
                value="${escAttr(lot)}" placeholder="No. Lot">
        </div>
        <div class="col-2">
            <input type="number" class="form-control form-control-sm loc-qty"
                value="${escAttr(qty)}" min="0" step="any" placeholder="0" required>
        </div>
        <div class="col-2 loc-actions">
            <button type="button" class="loc-add-lot" title="Tambah lot di lokasi ini">
                <i class="bx bx-plus"></i>
            </button>
            <button type="button" class="loc-rm" title="Hapus baris ini">
                <i class="bx bx-trash"></i>
            </button>
        </div>
    </div>`;
            }

            function clearLocCell($row) {
                let select = $row.find('select.location-select')[0];
                if (select && select.tomselect) select.tomselect.destroy();
                $row.find('.loc-cell').empty();
            }

            // Baris ini memegang pilihan lokasi (dropdown)
            function setLocHead($row, location) {

                clearLocCell($row);

                let options = allLocations.map(function(l) {
                    return `<option value="${escAttr(l)}">${escAttr(l)}</option>`;
                }).join('');

                $row.find('.loc-cell').html(`
        <select class="form-select form-select-sm location-select" required>
            <option value="">Pilih / Ketik Lokasi</option>
            ${options}
        </select>`);

                let select = $row.find('select.location-select')[0];
                initLocSelect(select);

                if (location) {
                    if (!select.tomselect.options[location]) {
                        select.tomselect.addOption({
                            value: location,
                            text: location
                        });
                    }
                    select.tomselect.setValue(location, true);
                }
            }

            // Baris ini lot tambahan: ikut lokasi baris pertama kelompoknya
            function setLocSub($row) {
                clearLocCell($row);
                $row.find('.loc-cell').html(`
        <div class="loc-same">
            <i class="bx bx-subdirectory-right"></i>
            <span class="loc-same-name"></span>
        </div>`);
            }

            // Nomori ulang field + tandai duplikat. Return false kalau ada lokasi+lot ganda.
            function reindexLocEditor(container) {

                let k = 0;
                let seen = {};
                let ok = true;

                $(container).find('.loc-lot').removeClass('is-invalid');

                $(container).find('.loc-group').each(function() {

                    let loc = String($(this).find('select.location-select').val() || '').trim();

                    $(this).find('.loc-row').each(function() {

                        let $r = $(this);

                        $r.find('.loc-hidden-loc').attr('name', `locations[${k}][location]`).val(loc);
                        $r.find('.loc-lot').attr('name', `locations[${k}][lot]`);
                        $r.find('.loc-qty').attr('name', `locations[${k}][quantity]`);
                        $r.find('.loc-same-name').text(loc || 'pilih lokasi di atas');
                        k++;

                        if (loc !== '') {
                            let key = loc.toUpperCase() + '||' + String($r.find('.loc-lot').val()).trim();
                            if (seen[key]) {
                                $r.find('.loc-lot').addClass('is-invalid');
                                ok = false;
                            }
                            seen[key] = true;
                        }
                    });
                });

                return ok;
            }

            function addLocGroup(container, location, lots) {

                lots = (lots && lots.length) ? lots : [{
                    lot: '',
                    qty: ''
                }];

                let $g = $('<div class="loc-group"></div>');
                $(container).append($g);

                lots.forEach(function(x, i) {
                    let $r = $(locRowHtml(x.lot, x.qty));
                    $g.append($r);
                    if (i === 0) {
                        setLocHead($r, location);
                    } else {
                        setLocSub($r);
                    }
                });

                reindexLocEditor(container);

                return $g;
            }

            function clearLocEditor(container) {
                $(container).find('select.location-select').each(function() {
                    if (this.tomselect) this.tomselect.destroy();
                });
                $(container).empty();
            }

            // Tambah lot di lokasi yang sama (baris baru di bawah kelompoknya)
            $(document).on('click', '.loc-add-lot', function() {
                let $g = $(this).closest('.loc-group');
                let $r = $(locRowHtml('', ''));
                $g.append($r);
                setLocSub($r);
                reindexLocEditor($g.closest('.loc-editor'));
                $r.find('.loc-lot').trigger('focus');
            });

            // Hapus satu baris lot
            $(document).on('click', '.loc-rm', function() {

                let $row = $(this).closest('.loc-row');
                let $g = $row.closest('.loc-group');
                let $editor = $g.closest('.loc-editor');
                let $rows = $g.find('.loc-row');

                if ($rows.length === 1) {
                    // lot terakhir di lokasi ini -> hapus lokasinya
                    if ($editor.find('.loc-group').length <= 1) {
                        locToast('warning', 'Minimal harus ada satu lokasi.');
                        return;
                    }
                    clearLocCell($row);
                    $g.remove();

                } else if ($row.is($rows.first())) {
                    // baris pemegang lokasi dihapus -> lokasi dipindah ke baris berikutnya
                    let loc = $row.find('select.location-select').val() || '';
                    clearLocCell($row);
                    $row.remove();
                    setLocHead($g.find('.loc-row').first(), loc);

                } else {
                    $row.remove();
                }

                reindexLocEditor($editor);
            });

            $(document).on('change', '.loc-editor select.location-select', function() {
                reindexLocEditor($(this).closest('.loc-editor'));
            });

            $(document).on('input', '.loc-editor .loc-lot', function() {
                reindexLocEditor($(this).closest('.loc-editor'));
            });

            // Cegah submit kalau ada lokasi + lot yang sama persis
            ['formLocationStock', 'editLocationStockForm'].forEach(function(id) {
                let form = document.getElementById(id);
                if (!form) return;

                form.addEventListener('submit', function(e) {
                    let editor = form.querySelector('.loc-editor');
                    if (editor && !reindexLocEditor(editor)) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        locToast('error', 'Ada lokasi dengan lot yang sama. Ubah nomor lot atau gabungkan qty-nya.');
                    }
                }, true);
            });
            // ==========================================================================================


            // ================================= FORM TAMBAH =================================
            addLocGroup('#locationContainer');

            $('#btnAddLocation').click(function() {
                let $g = addLocGroup('#locationContainer');
                $g.find('select.location-select')[0].tomselect.focus();
            });

            // Reset form Tambah setiap kali modalnya ditutup
            $('#addLocationStockModal').on('hidden.bs.modal', function() {

                clearLocEditor('#locationContainer');

                $('#formLocationStock')[0].reset();

                if (itemTomSelect) {
                    itemTomSelect.clear();
                    itemTomSelect.clearOptions();
                }

                $('#selectedItemInfo').addClass('d-none');

                // kembalikan 1 baris lokasi kosong sebagai default
                addLocGroup('#locationContainer');
            });
            // ==========================================================================================


            // ================================= FORM EDIT =================================
            $(document).on('click', '.btnEditLocationStock', function() {

                let id = $(this).data('id');

                clearLocEditor('#editLocationContainer');

                $.ajax({
                    url: '/location-stock/' + id + '/edit',
                    type: 'GET',
                    success: function(res) {

                        $('#editLocationStockForm').attr('action', '/location-stock/' + id);

                        $('#edit_item_code_internal').text(res.item.item_code_internal ?? '-');
                        $('#edit_item_name').text(res.item.name ?? '-');
                        $('#edit_item_vendor').text(res.item.vendor ? res.item.vendor.name : '-');

                        // Kelompokkan baris stok per lokasi
                        let groups = [];
                        let byName = {};

                        res.item.locations.forEach(function(loc) {

                            let name = loc.location_name;

                            if (!byName[name]) {
                                byName[name] = {
                                    name: name,
                                    lots: []
                                };
                                groups.push(byName[name]);
                            }

                            let q = loc.pivot.quantity;

                            byName[name].lots.push({
                                lot: loc.pivot.lot ?? '',
                                qty: (q !== '' && q !== null && q !== undefined) ? parseFloat(q) : ''
                            });
                        });

                        groups.forEach(function(g) {
                            addLocGroup('#editLocationContainer', g.name, g.lots);
                        });

                        if (!groups.length) {
                            addLocGroup('#editLocationContainer');
                        }

                        $('#editLocationStockModal').modal('show');
                    }
                });
            });

            $('#btnEditLocation').click(function() {
                let $g = addLocGroup('#editLocationContainer');
                $g.find('select.location-select')[0].tomselect.focus();
            });
            // ==========================================================================================

        </script>

        <script>
            $('#editLocationStockForm').submit(function(e) {
                e.preventDefault();

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),

                    beforeSend: function() {
                        $('#editLocationStockForm button[type="submit"]').prop('disabled', true);
                    },

                    success: function(res) {

                        $('#editLocationStockModal').modal('hide');

                        $('#editLocationStockForm button[type="submit"]').prop('disabled', false);

                        table.ajax.reload(null, false);

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: res.message,
                            showConfirmButton: false,
                            timer: 2000,
                            didOpen: () => {
                                document.querySelector('.swal2-container').style.zIndex =
                                    '9999999';
                            }
                        });

                    },

                    error: function(xhr) {

                        $('#editLocationStockForm button[type="submit"]').prop('disabled', false);

                        let message = 'Terjadi kesalahan.';

                        if (xhr.responseJSON?.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: message
                        });

                    }
                });
            });
        </script>

        <style>
            /* ---------- Modal Pindahkan Barang (gaya sama dengan Scan Lokasi) ---------- */
            .scanner-box { width: 100%; max-width: 280px; aspect-ratio: 1 / 1; position: relative; }
            .scanner-corner { position: absolute; width: 26px; height: 26px; border: 3px solid #2563eb; z-index: 2; pointer-events: none; }
            .scanner-corner.tl { top: -4px; left: -4px; border-right: none; border-bottom: none; border-radius: 8px 0 0 0; }
            .scanner-corner.tr { top: -4px; right: -4px; border-left: none; border-bottom: none; border-radius: 0 8px 0 0; }
            .scanner-corner.bl { bottom: -4px; left: -4px; border-right: none; border-top: none; border-radius: 0 0 0 8px; }
            .scanner-corner.br { bottom: -4px; right: -4px; border-left: none; border-top: none; border-radius: 0 0 8px 0; }
            #moveStockReader { width: 100%; height: 100%; overflow: hidden; border-radius: 12px; }
            #moveStockReader video, #moveStockReader canvas { width: 100% !important; height: 100% !important; object-fit: cover; border-radius: 12px; }
            .ts-dropdown { z-index: 2500 !important; }
            .swal2-container { z-index: 3000 !important; }
            .ts-dropdown.move-dd { border-radius: .75rem; border: 0; box-shadow: 0 16px 36px -10px rgba(43, 51, 80, .3); overflow: hidden; }
            .ts-dropdown.move-dd .active { background: #eef0ff; color: #4f46e5; }
            #moveStockModal select.as-input { padding-left: .8rem; }
            #moveStockModal .modal-content { border: 0; border-radius: 1.4rem; overflow: hidden; box-shadow: 0 25px 60px -12px rgba(30, 41, 90, .35); }
            #moveStockModal .as-hero { padding: 1.5rem 2rem 1.25rem; background: #fff; border-bottom: 1px solid #eceef5; }
            #moveStockModal .as-hero-icon { width: 48px; height: 48px; border-radius: 1rem; display: grid; place-items: center; font-size: 1.5rem; color: #4f46e5; background: #eef0ff; }
            #moveStockModal .as-hero h4 { color: #2b3350; letter-spacing: -.01em; }
            #moveStockModal .as-hero small { color: #8a93a8; }
            #moveStockModal .as-body { padding: 1.5rem 2rem .5rem; background: #f5f6fb; }
            #moveStockModal .as-alert { margin-bottom: 1rem; padding: .7rem 1rem; border-radius: .8rem; font-size: .85rem; font-weight: 600; color: #be123c; background: #fff1f4; border: 1px solid #fecdd6; }
            #moveStockModal .as-label { display: block; margin-bottom: .3rem; font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #8a93a8; }
            #moveStockModal .as-field { position: relative; }
            #moveStockModal .as-field > i { position: absolute; left: .8rem; top: 50%; transform: translateY(-50%); color: #a5adc2; font-size: 1.05rem; pointer-events: none; }
            #moveStockModal .as-input { width: 100%; border: 1.5px solid #e6e9f2; background: #f8f9fd; border-radius: .75rem; padding: .5rem .8rem; font-size: .875rem; color: #2b3350; transition: border-color .15s, box-shadow .15s, background .15s; }
            #moveStockModal .as-field > i + .as-input { padding-left: 2.35rem; }
            #moveStockModal .as-input:focus { outline: 0; background: #fff; border-color: #7c3aed; box-shadow: 0 0 0 4px rgba(124, 58, 237, .12); }
            #moveStockModal .as-help { display: block; margin-top: .35rem; font-size: .74rem; color: #8a93a8; }
            #moveStockModal .as-pill-btn { border: 0; border-radius: 50rem; padding: .35rem .9rem; font-size: .75rem; font-weight: 600; color: #4f46e5; background: #eef0ff; }
            #moveStockModal .as-pill-btn:hover { color: #fff; background: #4f46e5; }
            #moveStockModal .as-scan-status { display: inline-flex; align-items: center; gap: .4rem; margin-top: .5rem; padding: .3rem .8rem; border-radius: 50rem; font-size: .76rem; font-weight: 600; }
            #moveStockModal .as-scan-status.is-wait { color: #4f46e5; background: #eef0ff; }
            #moveStockModal .as-scan-status.is-ok { color: #047857; background: #e7f8f0; }
            #moveStockModal .as-scan-status.is-fail { color: #be123c; background: #fff1f4; }
            #moveStockModal .as-cam-btn { flex-shrink: 0; width: 40px; height: 40px; display: grid; place-items: center; border: 0; border-radius: .75rem; font-size: 1.2rem; color: #4f46e5; background: #eef0ff; transition: all .15s; }
            #moveStockModal .as-cam-btn:hover { color: #fff; background: #4f46e5; }
            #moveStockModal .as-summary { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.25rem; padding: 1.1rem 1.4rem; background: #fff; border-radius: 1.1rem; box-shadow: 0 2px 10px -4px rgba(43, 51, 80, .12); }
            #moveStockModal .as-chip { display: inline-flex; align-items: center; padding: .25rem .75rem; border-radius: 50rem; font-size: .74rem; font-weight: 600; }
            #moveStockModal .as-chip-gray { color: #5a6482; background: #eceef6; }
            #moveStockModal .as-chip-indigo { color: #4f46e5; background: #eef0ff; }
            #moveStockModal .as-qty { flex-shrink: 0; padding: .45rem 1rem; border-radius: 50rem; font-size: .85rem; font-weight: 700; color: #fff; background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 8px 18px -8px rgba(79, 70, 229, .6); }
            #moveStockModal .as-card { position: relative; background: #fff; border-radius: 1.1rem; padding: 1.25rem 1.4rem 1.4rem 1.7rem; box-shadow: 0 2px 10px -4px rgba(43, 51, 80, .12); }
            #moveStockModal .as-card::before { content: ""; position: absolute; left: 0; top: 1.1rem; bottom: 1.1rem; width: 5px; border-radius: 0 6px 6px 0; background: linear-gradient(180deg, #4f46e5, #db2777); }
            #moveStockModal .as-card-title { display: flex; align-items: center; gap: .7rem; margin-bottom: 1.1rem; }
            #moveStockModal .as-card-title strong { display: block; color: #2b3350; font-size: .98rem; }
            #moveStockModal .as-card-title small { color: #8a93a8; }
            #moveStockModal .as-card-icon { width: 2.4rem; height: 2.4rem; flex-shrink: 0; display: grid; place-items: center; border-radius: .8rem; font-size: 1.2rem; color: #4f46e5; background: #eef0ff; }
            #moveStockModal .as-card-icon.is-pink { color: #db2777; background: #fdf0f7; }
            #moveStockModal.is-staging .ms-lot-wrap { display: none; }
            #moveStockModal .as-footer { display: flex; justify-content: flex-end; gap: .6rem; padding: 1rem 2rem 1.4rem; background: #f5f6fb; }
            #moveStockModal .as-btn-save { border: 0; border-radius: .8rem; padding: .6rem 1.6rem; font-weight: 600; color: #fff; background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 10px 22px -8px rgba(79, 70, 229, .65); }
            #moveStockModal .as-btn-save:hover { color: #fff; filter: brightness(1.08); }
            #moveStockModal .as-btn-save:disabled { opacity: .6; }
            #moveStockModal .as-btn-cancel { border: 0; border-radius: .8rem; padding: .6rem 1.3rem; font-weight: 600; color: #5a6482; background: #e9ebf5; }
            #moveStockModal .ts-wrapper .ts-control { min-height: 40px; border: 1.5px solid #e6e9f2; border-radius: .75rem; background: #f8f9fd; padding: .45rem .8rem; box-shadow: none; }
            #moveStockModal .ts-wrapper.focus .ts-control { background: #fff; border-color: #7c3aed; box-shadow: 0 0 0 4px rgba(124, 58, 237, .12); }
        </style>

        <script>
            $(function() {
                const modalEl = document.getElementById('moveStockModal');
                const moveModal = new bootstrap.Modal(modalEl, { focus: false });
                const optionsUrl = "{{ route('scan.location.options') }}";

                let moveScanner = null;
                let moveItemId = null;
                let moveSources = [];
                let moveQtyByIdx = {};
                let moveLotByIdx = {};
                let moveMode = 'stock';
                let moveLastScan = '';

                function esc(t) { return $('<div>').text(t).html(); }
                function fmt(n) { return Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 }); }
                function srcLabel(s) { return (s.location_name || '-') + (s.lot ? ' · Lot ' + s.lot : ' · Tanpa lot') + ' (' + fmt(s.qty) + ')'; }

                // Lokasi asal yang dikecualikan dari tujuan: hanya kalau semua asal satu lokasi
                function excludeId() {
                    const ids = tsSrc.items.map(function(i) { return moveSources[i].location_id; });
                    const uniq = ids.filter(function(v, i) { return ids.indexOf(v) === i; });
                    return uniq.length === 1 ? uniq[0] : '';
                }

                const tsSrc = new TomSelect('#moveStockSource', {
                    plugins: ['remove_button'],
                    maxItems: null,
                    hideSelected: true,
                    closeAfterSelect: false,
                    dropdownParent: 'body',
                    onInitialize: function() { this.dropdown.classList.add('move-dd'); }
                });

                const ts = new TomSelect('#moveStockTarget', {
                    valueField: 'id',
                    labelField: 'label',
                    searchField: ['location_name', 'location_code'],
                    maxOptions: 30,
                    preload: 'focus',
                    loadThrottle: 250,
                    dropdownParent: 'body',
                    onInitialize: function() { this.dropdown.classList.add('move-dd'); },
                    shouldLoad: function() { return true; },
                    load: function(query, callback) {
                        $.get(optionsUrl, { q: query, exclude: excludeId() })
                            .done(function(res) { callback(res); })
                            .fail(function() { callback(); });
                    },
                    render: {
                        option: function(d, e) {
                            return '<div class="py-1">' + e(d.location_name || d.location_code || '-') + '</div>';
                        },
                        item: function(d, e) {
                            return '<div>' + e(d.location_name || d.location_code || '-') + '</div>';
                        },
                        no_results: function() {
                            return '<div class="no-results p-2 small text-muted">Lokasi tidak ditemukan</div>';
                        }
                    }
                });

                function showAlert(msg) { $('#moveStockAlert').text(msg).removeClass('d-none'); }
                function hideAlert() { $('#moveStockAlert').addClass('d-none').text(''); }

                function setScanStatus(type, html) {
                    $('#moveStockScanStatus')
                        .removeClass('d-none is-wait is-ok is-fail')
                        .addClass('is-' + type)
                        .html(html);
                }

                function clearScanStatus() { $('#moveStockScanStatus').addClass('d-none').empty(); }

                function resetTarget() {
                    ts.clear(true);
                    ts.clearOptions();
                    ts.loadedSearches = {};
                }

                // Simpan qty yang sedang diketik, lalu gambar ulang daftar qty per asal
                function renderQtyList() {
                    $('#moveStockQtyList .ms-qty').each(function() {
                        moveQtyByIdx[$(this).data('idx')] = $(this).val();
                    });
                    $('#moveStockQtyList .ms-lot').each(function() {
                        moveLotByIdx[$(this).data('idx')] = $(this).val();
                    });

                    const selected = tsSrc.items;
                    let total = 0;
                    let html = '';

                    selected.forEach(function(i) {
                        const s = moveSources[i];
                        const val = moveQtyByIdx[i] !== undefined ? moveQtyByIdx[i] : s.qty;
                        total += parseFloat(val) || 0;

                        const lotVal = moveLotByIdx[i] !== undefined ? moveLotByIdx[i] : s.lot;

                        html += '<div class="mb-3">'
                            + '<div class="small fw-semibold mb-1" style="min-width:0;">' + esc(srcLabel(s)) + '</div>'
                            + '<div class="d-flex align-items-center gap-2">'
                            + '<div class="as-field" style="width:150px;flex-shrink:0;">'
                            + '<i class="bx bx-cube-alt"></i>'
                            + '<input type="number" class="as-input ms-qty" data-idx="' + i + '" min="0.01" step="0.01" max="' + s.qty + '" value="' + val + '" title="Qty dipindah">'
                            + '</div>'
                            + '<div class="as-field flex-grow-1 ms-lot-wrap" style="min-width:0;">'
                            + '<i class="bx bx-purchase-tag-alt"></i>'
                            + '<input type="text" class="as-input ms-lot" data-idx="' + i + '" list="moveLotList" maxlength="255" autocomplete="off" placeholder="Lot tujuan (kosong = tanpa lot)" value="' + esc(lotVal).replace(/"/g, '&quot;') + '">'
                            + '</div></div></div>';
                    });

                    html += '<datalist id="moveLotList"></datalist>';
                    $('#moveStockQtyList').html(html);
                    fillLotList();
                    $('#moveStockQtyWrap').toggleClass('d-none', !selected.length);
                    $('#moveStockFromName').text(selected.length + ' asal dipilih');
                    $('#moveStockAvail').text(fmt(total));
                }

                // Daftar lot yang sudah ada di lokasi tujuan (saran saja; boleh ketik lot baru)
                let moveTargetLots = [];

                function fillLotList() {
                    const $dl = $('#moveLotList').empty();
                    moveTargetLots.forEach(function(l) {
                        $dl.append($('<option>').attr('value', l));
                    });
                }

                ts.on('change', function(val) {
                    moveTargetLots = [];
                    fillLotList();

                    const opt = val ? ts.options[val] : null;
                    if (!opt || !moveItemId) return;

                    $.get("{{ route('stock-mutation.lots') }}", {
                        item_id: moveItemId,
                        location: opt.location_name
                    }).done(function(res) {
                        moveTargetLots = (res || [])
                            .map(function(r) { return r.id; })
                            .filter(function(v) { return v !== ''; });
                        fillLotList();
                    });
                });

                tsSrc.on('change', function() {
                    renderQtyList();

                    // Tujuan tidak boleh sama dengan salah satu asal
                    const t = ts.getValue();
                    const srcLocIds = tsSrc.items.map(function(i) { return String(moveSources[i].location_id); });
                    if (t && srcLocIds.indexOf(String(t)) !== -1) {
                        resetTarget();
                        clearScanStatus();
                        moveLastScan = '';
                    }
                });

                function setMoveMode(mode) {
                    moveMode = mode;
                    const staging = mode === 'staging';
                    $('#moveModeStaging').prop('checked', staging);
                    $('#moveModeStock').prop('checked', !staging);
                    $('#moveTargetStockWrap').toggleClass('d-none', staging);
                    $('#moveTargetStagingWrap').toggleClass('d-none', !staging);
                    $(modalEl).toggleClass('is-staging', staging);
                    if (staging) stopCamera();
                }

                $('input[name="moveMode"]').on('change', function() {
                    setMoveMode(this.value);
                });

                $(document).on('input', '#moveStockQtyList .ms-lot', function() {
                    moveLotByIdx[$(this).data('idx')] = $(this).val();
                });

                $(document).on('input', '#moveStockQtyList .ms-qty', function() {
                    moveQtyByIdx[$(this).data('idx')] = $(this).val();
                    let total = 0;
                    $('#moveStockQtyList .ms-qty').each(function() { total += parseFloat($(this).val()) || 0; });
                    $('#moveStockAvail').text(fmt(total));
                });

                $('#btnMoveStockAll').on('click', function() {
                    $('#moveStockQtyList .ms-qty').each(function() {
                        const i = $(this).data('idx');
                        $(this).val(moveSources[i].qty);
                        moveQtyByIdx[i] = moveSources[i].qty;
                    });
                    $('#moveStockQtyList .ms-qty').first().trigger('input');
                });

                function stopCamera() {
                    if (!moveScanner) return Promise.resolve();
                    const sc = moveScanner;
                    moveScanner = null;
                    return sc.stop().catch(function() {}).then(function() {
                        $('#moveStockCamWrap').addClass('d-none');
                    });
                }

                function startCamera() {
                    if (typeof Html5Qrcode === 'undefined') {
                        showAlert('Scanner kamera tidak tersedia di halaman ini.');
                        return;
                    }

                    $('#moveStockCamWrap').removeClass('d-none');
                    moveScanner = new Html5Qrcode('moveStockReader');
                    moveScanner.start(
                        { facingMode: 'environment' },
                        { fps: 5, qrbox: 180, aspectRatio: 1 },
                        function(text) {
                            if (text === moveLastScan) return;
                            moveLastScan = text;

                            ts.setTextboxValue(text);
                            setScanStatus('wait', '<i class="bx bx-loader-alt bx-spin"></i> Kode terbaca: ' + esc(text) + ' &mdash; mencari lokasi...');
                            lookupTarget(text);
                        },
                        function() {}
                    ).catch(function() {
                        moveScanner = null;
                        $('#moveStockCamWrap').addClass('d-none');
                        showAlert('Kamera tidak dapat dibuka.');
                    });
                }

                function lookupTarget(text) {
                    const safe = esc(text);

                    $.get(optionsUrl, { q: text, exact: 1, exclude: excludeId() })
                        .done(function(res) {
                            if (!res.length) {
                                moveLastScan = '';
                                setScanStatus('fail', '<i class="bx bx-error-circle"></i> Kode terbaca: ' + safe + ' &mdash; lokasi tidak ditemukan');
                                return;
                            }

                            hideAlert();
                            ts.addOption(res[0]);
                            ts.setValue(res[0].id);
                            setScanStatus('ok', '<i class="bx bx-check-circle"></i> Kode terbaca: ' + safe + ' &mdash; ' + esc(res[0].location_name || ''));
                            stopCamera();
                        })
                        .fail(function() {
                            moveLastScan = '';
                            setScanStatus('fail', '<i class="bx bx-error-circle"></i> Kode terbaca: ' + safe + ' &mdash; gagal mencari lokasi');
                        });
                }

                $(document).on('click', '.btnMoveStock', function() {
                    const id = $(this).data('id');

                    $.get('/location-stock/' + id + '/edit')
                        .done(function(res) {
                            moveSources = (res.item.locations || [])
                                .filter(function(l) { return Number(l.pivot.quantity) > 0; })
                                .map(function(l) {
                                    return {
                                        location_id: l.id,
                                        location_name: l.location_name,
                                        lot: l.pivot.lot ? String(l.pivot.lot) : '',
                                        qty: Number(l.pivot.quantity)
                                    };
                                });

                            if (!moveSources.length) {
                                Swal.fire({ icon: 'info', title: 'Tidak ada stok', text: 'Barang ini tidak punya stok yang bisa dipindahkan.' });
                                return;
                            }

                            moveItemId = id;
                            moveQtyByIdx = {};
                            moveLotByIdx = {};
                            moveTargetLots = [];
                            $('#moveStagingLocation').val('');
                            setMoveMode('stock');

                            hideAlert();
                            clearScanStatus();
                            resetTarget();
                            moveLastScan = '';

                            $('#moveStockItemName').text(
                                [res.item.item_code_internal, res.item.name].filter(Boolean).join(' - ') || '-'
                            );

                            tsSrc.clear(true);
                            tsSrc.clearOptions();
                            moveSources.forEach(function(s, i) {
                                tsSrc.addOption({ value: String(i), text: srcLabel(s) });
                            });
                            tsSrc.refreshOptions(false);

                            // hanya satu asal -> langsung terpilih
                            if (moveSources.length === 1) tsSrc.setValue(['0'], true);
                            renderQtyList();

                            moveModal.show();
                        })
                        .fail(function() {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data stok barang tidak dapat dimuat.' });
                        });
                });

                $('#btnMoveStockCam').on('click', function() {
                    if (moveScanner) {
                        stopCamera();
                    } else {
                        hideAlert();
                        startCamera();
                    }
                });

                modalEl.addEventListener('hidden.bs.modal', function() {
                    stopCamera();
                });

                $('#btnConfirmMoveStock').on('click', function() {
                    hideAlert();

                    const target = ts.getValue();
                    const selected = tsSrc.items.slice();

                    if (!selected.length) {
                        showAlert('Pilih minimal satu asal (lokasi & lot).');
                        return;
                    }

                    const toStaging = moveMode === 'staging';

                    if (!toStaging && !target) {
                        showAlert('Pilih atau scan lokasi tujuan terlebih dahulu.');
                        return;
                    }

                    const jobs = [];

                    for (let k = 0; k < selected.length; k++) {
                        const i = selected[k];
                        const s = moveSources[i];
                        const qty = parseFloat($('#moveStockQtyList .ms-qty[data-idx="' + i + '"]').val());

                        if (toStaging && !Number.isInteger(qty)) {
                            showAlert('Qty ke Staging In harus bilangan bulat (tanpa koma).');
                            return;
                        }

                        if (!toStaging && String(s.location_id) === String(target)) {
                            showAlert('Lokasi tujuan sama dengan asal: ' + (s.location_name || '-') + '.');
                            return;
                        }

                        if (!qty || qty <= 0 || qty > s.qty) {
                            showAlert('Qty tidak valid untuk ' + (s.location_name || '-') + (s.lot ? ' · Lot ' + s.lot : '') + '. Maksimal ' + fmt(s.qty) + '.');
                            return;
                        }

                        const toLot = $.trim($('#moveStockQtyList .ms-lot[data-idx="' + i + '"]').val() || '');

                        jobs.push({ idx: i, src: s, qty: qty, toLot: toLot });
                    }

                    const targetName = toStaging
                        ? 'Staging In'
                        : ((ts.options[target] && ts.options[target].location_name) || 'lokasi tujuan');
                    const btn = $(this).prop('disabled', true);
                    let doneCount = 0;

                    function finishOk() {
                        modalEl.addEventListener('hidden.bs.modal', function() {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: doneCount + ' asal berhasil dipindahkan ke ' + targetName + '.',
                                timer: 2500,
                                showConfirmButton: false
                            });
                            table.ajax.reload(null, false);
                        }, { once: true });

                        btn.prop('disabled', false);
                        moveModal.hide();
                    }

                    function next(n) {
                        if (n >= jobs.length) {
                            finishOk();
                            return;
                        }

                        const j = jobs[n];

                        $.ajax({
                            url: "{{ route('scan.location.move') }}",
                            method: 'POST',
                            data: Object.assign({
                                _token: "{{ csrf_token() }}",
                                item_id: moveItemId,
                                from_location_id: j.src.location_id,
                                lot: j.src.lot,
                                qty: j.qty
                            }, toStaging ? {
                                to_staging_in: 1,
                                staging_location: $('#moveStagingLocation').val() || ''
                            } : {
                                to_location_id: target,
                                to_lot: j.toLot
                            })
                        }).done(function() {
                            doneCount++;
                            // yang sudah berhasil dikeluarkan dari pilihan supaya tidak terkirim dua kali
                            tsSrc.removeItem(String(j.idx), true);
                            next(n + 1);
                        }).fail(function(xhr) {
                            const r = xhr.responseJSON || {};
                            const msg = r.message
                                || (r.errors ? Object.values(r.errors).flat()[0] : '')
                                || 'Terjadi kesalahan (' + xhr.status + ').';

                            showAlert('Gagal memindahkan ' + (j.src.location_name || '-') + (j.src.lot ? ' · Lot ' + j.src.lot : '') + ': ' + msg
                                + (doneCount ? ' (' + doneCount + ' asal sebelumnya sudah berhasil dipindahkan)' : ''));

                            if (doneCount) {
                                renderQtyList();
                                table.ajax.reload(null, false);
                            }

                            btn.prop('disabled', false);
                        });
                    }

                    next(0);
                });
            });
        </script>
        <script>
            // ============ TAMPILAN FILTER (penanda aktif, hapus pencarian, preset tanggal) ============
            (function() {
                const $bar = $('#filterBar');
                const chipFilters = ['#filterLocation', '#filterVendor'];

                function filled($el) {
                    return String($el.val() || '').trim() !== '';
                }

                function refreshFilterState() {
                    let count = 0;

                    const searchFilled = filled($('#customSearch'));
                    $('.fx-search').toggleClass('has-value', searchFilled);
                    if (searchFilled) count++;

                    chipFilters.forEach(function(sel) {
                        const on = filled($(sel));
                        $(sel).closest('.fx-chip').toggleClass('is-active', on);
                        if (on) count++;
                    });

                    // Filter dari link dashboard (?filter=low_stock) tidak ada di dropdown,
                    // tapi tetap dihitung sebagai filter aktif.
                    if (typeof activeUrlFilter !== 'undefined' && activeUrlFilter) count++;

                    const inc = $('#filterIncoterms').val() || [];
                    if (inc.length) count++;

                    $bar.toggleClass('has-active', count > 0);
                    $('#filterCount').text(count > 0 ? count + ' filter aktif' : '');
                }

                $('#customSearch, #filterIncoterms, ' + chipFilters.join(', ')).on('input change', refreshFilterState);

                // Handler lama mengisi nilai lewat .val() (tanpa event), jadi cek ulang sesudahnya.
                $('#btnResetFilter, #clearActiveFilterBtn').on('click', function() {
                    setTimeout(refreshFilterState, 0);
                });

                $('#customSearchClear').on('click', function() {
                    $('#customSearch').val('').trigger('input').trigger('focus');
                });

                refreshFilterState();
            })();
        </script>
    @endpush
@endsection
@extends('master')
@section('title', 'Bill Packing ' . $payload['so_number'])
@section('content')
    {{-- ================= TEMA (selaras halaman Barang & Staging Out) ================= --}}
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
        .modal-aesthetic .form-label,
        .modal-aesthetic .row.fw-semibold.small.text-secondary {
            display: block;
            margin-bottom: .3rem;
            font-size: .68rem !important;
            font-weight: 700 !important;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #8a93a8 !important;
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
    </style>

    <style>
                .filter-toolbar-card {
                    background: #f8f9fb;
                    border: 1px solid #eceef2;
                    border-radius: 1rem;
                    padding: 1rem 1.1rem;
                    margin-bottom: 1rem;
                }

                .filter-toolbar-eyebrow {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: .5rem;
                    margin-bottom: .75rem;
                    color: #6c757d;
                    font-size: .8rem;
                    font-weight: 600;
                    letter-spacing: .02em;
                    text-transform: uppercase;
                }

                .filter-toolbar-eyebrow .filter-toolbar-eyebrow-label {
                    display: flex;
                    align-items: center;
                    gap: .5rem;
                }

                .filter-toolbar-eyebrow i {
                    color: var(--bs-primary);
                }

                .filter-toolbar {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: .75rem 1rem;
                    align-items: end;
                }

                .filter-label {
                    display: block;
                    font-size: .72rem;
                    font-weight: 600;
                    color: #8a93a3;
                    text-transform: uppercase;
                    letter-spacing: .02em;
                    margin-bottom: .3rem;
                }

                .filter-toolbar .input-group {
                    border-radius: .5rem;
                    overflow: hidden;
                    transition: box-shadow .15s ease;
                }

                .filter-toolbar .input-group:focus-within {
                    box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
                }

                .filter-toolbar .input-group-text,
                .filter-toolbar .form-control,
                .filter-toolbar .form-select {
                    border-color: #dfe3e9;
                }

                .filter-toolbar .form-select,
                .filter-toolbar .form-control {
                    font-size: .85rem;
                }

                .filter-toolbar .input-group .select2-container {
                    flex: 1 1 auto;
                    width: 1% !important;
                }

                .filter-toolbar .input-group .select2-container .select2-selection--single {
                    height: 31px !important;
                    border: 1px solid #dfe3e9;
                    border-left: none;
                    border-top-left-radius: 0;
                    border-bottom-left-radius: 0;
                    display: flex;
                    align-items: center;
                }

                .filter-toolbar .input-group .select2-container .select2-selection__rendered {
                    line-height: 29px !important;
                    padding-left: .75rem;
                    font-size: .85rem;
                }

                .filter-toolbar .input-group .select2-container .select2-selection__arrow {
                    height: 29px !important;
                }

                .filter-toolbar .input-group:focus-within .select2-container .select2-selection--single {
                    box-shadow: none;
                }

                @media (max-width: 991.98px) {
                    .filter-toolbar {
                        grid-template-columns: repeat(2, 1fr);
                    }
                }

                @media (max-width: 575.98px) {
                    .filter-toolbar {
                        grid-template-columns: 1fr;
                    }
                }
            </style>

    <style>
        .pb-wrap .filter-toolbar {
            grid-template-columns: repeat(3, 1fr);
        }

        @media (max-width: 767.98px) {
            .pb-wrap .filter-toolbar {
                grid-template-columns: 1fr;
            }
        }

        .pb-info-value {
            font-size: .95rem;
            font-weight: 700;
            color: #2b3350;
            word-break: break-word;
        }

        .pb-table {
            min-width: 960px;
            margin-bottom: 0;
        }

        .pb-table th,
        .pb-table td {
            padding: 12px 14px;
            vertical-align: middle;
        }

        .pb-table thead th {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: #8a93a8;
            white-space: nowrap;
        }

        /* Qty dengan tombol - dan + (bisa tanpa mengetik angka) */
        .pb-qty-group {
            max-width: 150px;
            margin: 0 auto;
            overflow: hidden; /* sudut tombol - dan + ikut membulat mengikuti kapsul */
        }

        .pb-qty-group .pb-qty-btn:first-child {
            border-radius: 0;
        }

        .pb-qty-btn {
            position: relative;
            z-index: 2;
            flex: 0 0 auto;
            width: 2.4rem;
            border: 0;
            font-size: 1.2rem;
            font-weight: 700;
            line-height: 1;
            color: #4f46e5;
            background: #eef0ff;
            cursor: pointer;
            pointer-events: auto;
            user-select: none;
            transition: background-color .15s, color .15s;
        }

        .pb-qty-btn:hover {
            color: #fff;
            background: #4f46e5;
        }

        .pb-qty-btn:active {
            filter: brightness(.92);
        }

        .pb-qty-group .pb-qty {
            text-align: center;
            font-weight: 600;
            padding-left: .2rem;
            padding-right: .2rem;
        }

        .pb-empty {
            padding: 1.5rem;
            text-align: center;
            color: #8a93a8;
            border: 1px dashed #cfd5e6;
            border-top: 0;
            border-radius: 0 0 .75rem .75rem;
        }

        .pb-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.25rem;
            padding: 1rem 1.25rem;
            background: #f8f9fb;
            border: 1px solid #eceef2;
            border-radius: 1rem;
        }

        .pb-total-label {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #8a93a8;
        }

        .pb-total {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -.01em;
            color: #2b3350;
        }

        .pb-print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .6rem 1.3rem;
            border: 0;
            border-radius: .8rem;
            font-size: .875rem;
            font-weight: 600;
            color: #0f5132;
            background: #d1e7dd;
            transition: filter .15s, background .15s, color .15s;
        }

        .pb-print-btn:hover {
            color: #fff;
            background: #198754;
        }

        /* ----- Koli: 1 koli tampil polos, 2+ koli tampil sebagai kartu ----- */
        .pb-koli-head {
            display: none;
        }

        #pbKolis.multi .pb-koli {
            margin-bottom: 1.1rem;
            padding: 1rem 1.1rem 1.1rem;
            background: #fff;
            border: 1px solid #e3e6f3;
            border-left: 4px solid #4f46e5;
            border-radius: 1rem;
            box-shadow: 0 8px 20px -14px rgba(43, 51, 80, .4);
        }

        #pbKolis.multi .pb-koli-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .5rem;
            margin-bottom: .75rem;
        }

        .pb-koli-badge {
            width: 34px;
            height: 34px;
            border-radius: .7rem;
            display: grid;
            place-items: center;
            font-size: 1.1rem;
            color: #4f46e5;
            background: #eef0ff;
        }

        .pb-koli-title {
            color: #2b3350;
        }

        .pb-koli-subtotal {
            font-size: .85rem;
            font-weight: 700;
            color: #4f46e5;
        }

        /* Isi koli (pilih item di dalam koli) */
        .pb-koli-items {
            display: none;
            align-items: flex-start;
            gap: .7rem;
            margin-bottom: .85rem;
        }

        #pbKolis.multi .pb-koli:not(.pb-shared) .pb-koli-items {
            display: flex;
        }

        .pb-koli-items-label {
            padding-top: .35rem;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
            color: #8a93a8;
        }

        .pb-chips {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
        }

        .pb-chip {
            position: relative;
            margin: 0;
            cursor: pointer;
        }

        .pb-chip input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .pb-chip span {
            display: inline-block;
            padding: .3rem .8rem;
            border: 1px solid #e3e6f3;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
            color: #6b7390;
            background: #f1f3f9;
            transition: background-color .15s, color .15s, border-color .15s;
        }

        .pb-chip:hover span {
            border-color: #4f46e5;
        }

        .pb-chip input:checked+span {
            color: #fff;
            background: #4f46e5;
            border-color: #4f46e5;
        }

        .pb-chip input:focus-visible+span {
            outline: 2px solid #4f46e5;
            outline-offset: 2px;
        }

        /* Material bersama (hanya tampil kalau koli lebih dari 1) */
        .pb-shared {
            display: none;
        }

        #pbKolis.multi .pb-shared {
            display: block;
            border-left-color: #e08a1e;
        }

        .pb-shared .pb-koli-badge {
            color: #b36a0b;
            background: #fff1dc;
        }

        .pb-shared .pb-koli-subtotal {
            color: #b36a0b;
        }

        /* Qty item per koli (satu item bisa dibagi ke beberapa koli) */
        .pb-chip-wrap {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
        }

        .pb-chip-qty {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
        }

        .pb-chip-qty-input {
            width: 64px;
            padding: .15rem .4rem;
            border: 1px solid #cfd4f1;
            border-radius: .5rem;
            font-size: .78rem;
            font-weight: 600;
            text-align: right;
        }

        .pb-chip-qty small {
            font-size: .72rem;
            color: #8a93a8;
        }

        .pb-unassigned {
            margin-top: .25rem;
            margin-bottom: .5rem;
            padding: .6rem .9rem;
            border-radius: .8rem;
            font-size: .82rem;
            color: #997404;
            background: #fff3cd;
        }

        /* ----- Tambah cepat: tombol material & paket ----- */
        .pb-quick {
            margin-bottom: .9rem;
            padding: .8rem .9rem;
            border: 1px solid #e3e6f3;
            border-radius: .9rem;
            background: #fafbff;
        }

        .pb-quick-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .5rem;
            margin-bottom: .5rem;
            font-size: .8rem;
            color: #6b7390;
        }

        .pb-quick-title {
            font-weight: 700;
            color: #3b3f73;
        }

        .pb-quick-tiles {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem;
            max-height: 9.5rem;
            overflow-y: auto;
        }

        .pb-tile {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 7rem;
            padding: .4rem 1.9rem .4rem .7rem;
            border: 1px solid #d8dcf0;
            border-radius: .7rem;
            background: #fff;
            color: #2f3452;
            text-align: left;
            line-height: 1.15;
            cursor: pointer;
            transition: border-color .15s, background-color .15s, transform .08s;
        }

        .pb-tile:hover,
        .pb-tile.on {
            border-color: #4f46e5;
            background: #eef0ff;
        }

        .pb-tile:active {
            transform: scale(.97);
        }

        .pb-tile-name {
            font-size: .82rem;
            font-weight: 600;
        }

        .pb-tile-meta {
            font-size: .7rem;
            color: #8a93a8;
        }

        .pb-tile-qty {
            position: absolute;
            top: .3rem;
            right: .4rem;
            min-width: 1.2rem;
            padding: 0 .3rem;
            border-radius: 1rem;
            background: #4f46e5;
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            text-align: center;
        }

        .pb-tile-qty:empty {
            display: none;
        }

        /* ----- Paket: tombol besar & jelas ----- */
        .pb-quick-presets {
            margin-top: .8rem;
            padding: .75rem .9rem;
            border: 1px solid #c7cbff;
            border-radius: .8rem;
            background: #eef0ff;
        }

        /* Judul di kiri, tombol simpan di kanan (sejajar judul) */
        .pb-presets-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            margin-bottom: .6rem;
        }

        .pb-presets-label {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-width: 0;
            line-height: 1.2;
        }

        .pb-presets-label b {
            font-size: .9rem;
            color: #3b3f73;
        }

        .pb-presets-label small {
            font-size: .72rem;
            color: #6b7390;
        }

        .pb-preset {
            display: inline-flex;
            align-items: stretch;
            border: 2px solid #4f46e5;
            border-radius: .7rem;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(79, 70, 229, .15);
        }

        .pb-preset-apply {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            min-height: 44px;
            padding: .55rem 1rem;
            border: 0;
            background: transparent;
            font-size: .92rem;
            font-weight: 700;
            color: #4f46e5;
            cursor: pointer;
            transition: background-color .15s, color .15s, transform .08s;
        }

        .pb-preset-apply:hover,
        .pb-preset-apply:focus-visible {
            background: #4f46e5;
            color: #fff;
        }

        .pb-preset-apply:active {
            transform: scale(.98);
        }

        .pb-preset-del {
            min-width: 40px;
            border: 0;
            border-left: 1px solid #d8dcf0;
            background: #fff;
            color: #9aa1bd;
            cursor: pointer;
        }

        .pb-preset-del:hover {
            background: #fdecee;
            color: #dc3545;
        }

        /* Nama paket + deskripsi (dari deskripsi carton box di dalam paket) */
        .pb-preset {
            max-width: 100%;
        }

        .pb-preset-apply {
            text-align: left;
        }

        .pb-preset-text {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            line-height: 1.25;
        }

        .pb-preset-desc {
            max-width: 280px;
            margin-top: .1rem;
            font-size: .72rem;
            font-weight: 500;
            color: #6b7390;
            white-space: normal;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .pb-preset-apply:hover .pb-preset-desc,
        .pb-preset-apply:focus-visible .pb-preset-desc {
            color: rgba(255, 255, 255, .85);
        }

        @media (max-width: 575.98px) {
            .pb-preset {
                width: 100%;
            }

            .pb-preset-apply {
                flex: 1 1 auto;
            }

            .pb-preset-desc {
                max-width: none;
            }
        }

        .pb-btn-save {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            gap: .3rem;
            min-height: 32px;
            padding: .25rem .75rem;
            border: 0;
            border-radius: .55rem;
            background: #4f46e5;
            color: #fff;
            font-size: .8rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .15s, transform .08s;
        }

        .pb-btn-save:hover {
            background: #4338ca;
        }

        .pb-btn-save:active {
            transform: scale(.98);
        }

        .pb-tile-custom {
            border-style: dashed;
            border-color: #4f46e5;
        }

        .pb-ck-info {
            padding: .6rem .8rem;
            border-radius: .6rem;
            background: #f4f5ff;
            font-size: .85rem;
            line-height: 1.5;
        }

        .pb-ck-info .pb-ck-warn {
            margin-top: .4rem;
            color: #b45309;
        }

        .pb-note {
            font-size: .78rem;
        }

        .pb-price-input {
            min-width: 120px;
            font-size: .85rem;
        }

        #pbKolis.multi .pb-koli.pb-active {
            box-shadow: 0 0 0 2px #c7cbff;
        }
    </style>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-0">Bill Packing</h4>
                <small class="text-muted">Rincian material packing yang akan diberikan ke customer</small>
            </div>
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <button type="button" class="btn btn-sm btn-primary pb-export-trigger d-none"
                    title="Export bill yang sudah tersimpan ke Excel">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span class="d-none d-md-inline ms-1">Export Excel</span>
                </button>
                <button type="button" class="btn btn-sm btn-success pb-print-trigger d-none">
                    <i class="bi bi-printer"></i>
                    <span class="d-none d-md-inline ms-1">Cetak / PDF</span>
                </button>
                <a href="{{ $backUrl }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i>
                    <span class="d-none d-md-inline ms-1">Kembali</span>
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="container-fluid px-4 pb-wrap modal-aesthetic">

                <div class="filter-toolbar-card">
                    <div class="filter-toolbar-eyebrow">
                        <div class="filter-toolbar-eyebrow-label">
                            <i class="bi bi-receipt"></i>
                            <span>Informasi SO</span>
                        </div>
                    </div>

                    <div class="filter-toolbar">
                        <div class="filter-group">
                            <span class="filter-label">No. SO</span>
                            <div class="pb-info-value">{{ $payload['so_number'] }}</div>
                        </div>
                        <div class="filter-group">
                            <span class="filter-label">Customer</span>
                            <div class="pb-info-value">{{ $payload['customer'] ?: '-' }}</div>
                        </div>
                        <div class="filter-group">
                            <span class="filter-label">Jumlah Item</span>
                            <div class="pb-info-value">{{ count($payload['items']) }} item</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div class="as-card-title mb-0">
                        <div class="as-card-icon"><i class="bx bx-package"></i></div>
                        <div>
                            <strong>Material yang dipakai</strong>
                            <small>Pilih material, lalu isi qty dengan tombol - / + atau ketik angka. Kalau SO dipacking jadi
                                beberapa kardus, klik <b>Tambah Koli</b> lalu pilih isi tiap koli.</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <a href="{{ route('packing-materials.index') }}" class="small fw-normal text-muted">
                            Kelola master material <i class="bx bx-link-external"></i>
                        </a>
                        @if (\Illuminate\Support\Facades\Route::has('packing-presets.index'))
                            <a href="{{ route('packing-presets.index') }}" class="small fw-normal text-muted">
                                Kelola paket <i class="bx bx-link-external"></i>
                            </a>
                        @endif
                        <button type="button" id="pbAddKoli" class="as-pill-btn">
                            <i class="bx bx-box me-1"></i> Tambah Koli
                        </button>
                    </div>
                </div>

                <div class="pb-quick" id="pbQuick">
                    <div class="pb-quick-head">
                        <span class="pb-quick-title"><i class="bx bx-bolt-circle me-1"></i>Tambah cepat: ketuk material untuk menambah 1</span>
                        <span class="d-flex align-items-center gap-3">
                            <span id="pbQuickTargetWrap" class="d-none">Masuk ke: <b id="pbQuickTarget"></b></span>
                            <button type="button" id="pbCustomBtn" class="as-pill-btn">
                                <i class="bx bx-ruler me-1"></i> Kardus custom (hitung ukuran)
                            </button>
                        </span>
                    </div>
                    <div class="pb-quick-tiles" id="pbQuickTiles"></div>
                    <div class="pb-quick-presets" id="pbPresetBar">
                        <div class="pb-presets-head">
                            <div class="pb-presets-label">
                                <b><i class="bx bx-layer me-1"></i>Paket</b>
                                <small>Ketuk untuk mengisi material sekaligus</small>
                            </div>
                            <button type="button" id="pbPresetSave" class="pb-btn-save"
                                title="Simpan isi bagian yang aktif sebagai paket baru">
                                <i class="bx bx-plus-circle"></i>
                                <span class="d-none d-sm-inline">Simpan sebagai paket</span>
                                <span class="d-sm-none">Simpan</span>
                            </button>
                        </div>
                        <span id="pbPresetList" class="d-flex flex-wrap gap-2"></span>
                    </div>
                </div>

                <div id="pbKolis"></div>

                <div id="pbUnassigned" class="pb-unassigned d-none"></div>

                <div class="pb-footer">
                    <div>
                        <div class="pb-total-label">Total Biaya Packing</div>
                        <div class="pb-total" id="pbTotal">Rp 0</div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" class="pb-print-btn pb-export-trigger d-none"
                            title="Export bill yang sudah tersimpan ke Excel">
                            <i class="bx bx-spreadsheet me-1"></i> Export Excel
                        </button>
                        <button type="button" class="pb-print-btn pb-print-trigger d-none">
                            <i class="bx bx-printer me-1"></i> Cetak / PDF
                        </button>
                        <button type="button" class="as-btn-save" id="pbSave">
                            <i class="bx bx-save me-1"></i> <span id="pbSaveLabel">Simpan Bill</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('script')
    {{-- SweetAlert2 dimuat per halaman (sama seperti halaman Staging Out) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-container {
            z-index: 20000 !important;
        }
    </style>
    <script>
        $(function() {
            const DATA = @json($payload);
            const URL_SAVE = @json(route('packing-bills.save'));
            const URL_PRINT = @json(route('packing-bills.print', ':id'));
            // Export Excel per bill (kalau route belum didaftarkan, tombolnya tetap tersembunyi).
            const URL_EXPORT_BILL = @json(\Illuminate\Support\Facades\Route::has('packing-bills.export-bill') ? route('packing-bills.export-bill', ':id') : null);
            // Route paket: kalau belum didaftarkan di routes, fitur paket otomatis disembunyikan.
            // Kardus custom: 1 kardus utuh 60x60 dianggap setara kotak 60x60x60 (luas bahan 6 x 60 x 60 = 21.600 cm2).
            const CUSTOM_KODE = 'CRTN-CUSTOM';
            // Material berpenanda "harga manual" di Master Material (mis. palet / peti custom):
            // ukuran dicatat seperti kardus custom, tapi harganya diisi user di form.
            const isManualMat = m => !!(m && m.harga_manual);
            const AREA_KARDUS = 6 * 60 * 60;
            const URL_PRESET_STORE = @json(\Illuminate\Support\Facades\Route::has('packing-presets.store') ? route('packing-presets.store') : null);
            const URL_PRESET_DEL = @json(\Illuminate\Support\Facades\Route::has('packing-presets.destroy') ? route('packing-presets.destroy', ':id') : null);
            const CSRF = @json(csrf_token());

            const state = {
                so: DATA.so_number,
                items: DATA.items || [],
                materials: DATA.materials || [],
                presets: DATA.presets || [],
                billId: DATA.bill ? DATA.bill.id : null
            };

            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));
            const money = n => 'Rp ' + (Number(n) || 0).toLocaleString('id-ID', {
                maximumFractionDigits: 2
            });
            const fmtQty = n => String(Number(n)).replace('.', ',');
            const parseQty = v => {
                const n = parseFloat(String(v ?? '').trim().replace(',', '.'));
                return isNaN(n) ? 0 : n;
            };
            // Harga ketikan user: terima "150000", "150.000", "150000,5", atau "1.500.000,50".
            const parseHarga = v => {
                let t = String(v ?? '').replace(/rp/ig, '').replace(/\s/g, '');
                if (!t) return 0;
                if (t.includes(',') && t.includes('.')) t = t.replace(/\./g, '').replace(',', '.');
                else if (/^\d{1,3}(\.\d{3})+$/.test(t)) t = t.replace(/\./g, '');
                else t = t.replace(',', '.');
                const n = parseFloat(t);
                return isNaN(n) || n < 0 ? 0 : n;
            };
            // Isian harga selalu tampil sebagai rupiah ("Rp 450.000"), diformat langsung saat mengetik.
            const fmtRp = n => (Number(n) > 0 ? 'Rp ' + Math.round(Number(n)).toLocaleString('id-ID') : '');
            const priceInputHtml = h =>
                `<input type="text" inputmode="numeric" autocomplete="off" class="form-control form-control-sm pb-price-input text-end" placeholder="Rp 0" value="${fmtRp(h)}">`;

            const $root = $('#pbKolis');
            let $activeSec = null; // bagian (koli / material bersama) tujuan tombol cepat
            const koliEls = () => $root.find('.pb-koli').not('.pb-shared');
            const isMulti = () => koliEls().length > 1;

            // Tombol Cetak / PDF langsung muncul begitu bill tersimpan.
            function refreshBillState() {
                $('.pb-print-trigger').toggleClass('d-none', !state.billId);
                $('.pb-export-trigger').toggleClass('d-none', !state.billId || !URL_EXPORT_BILL);
                $('#pbSaveLabel').text(state.billId ? 'Simpan Perubahan' : 'Simpan Bill');
            }

            // ---------- Kerangka koli / material bersama ----------
            function sectionHtml(kind) {
                const shared = kind === 'shared';
                return `
                <div class="pb-koli ${shared ? 'pb-shared' : ''}">
                    <div class="pb-koli-head">
                        <div class="d-flex align-items-center gap-2">
                            <span class="pb-koli-badge"><i class="bx ${shared ? 'bx-layer' : 'bx-box'}"></i></span>
                            <strong class="pb-koli-title">${shared ? 'Material Bersama' : 'Koli'}</strong>
                            ${shared ? '<span class="text-muted small">Dipakai semua koli, misalnya pallet atau wrapping</span>' : ''}
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="pb-koli-subtotal">Subtotal: Rp 0</span>
                            ${shared ? '' : '<button type="button" class="btn btn-sm btnRemove pb-koli-del" title="Hapus koli"><i class="bx bx-trash"></i></button>'}
                        </div>
                    </div>
                    ${shared ? '' : '<div class="pb-koli-items"><span class="pb-koli-items-label">Isi koli</span><div class="pb-chips"></div></div>'}
                    <div class="table-responsive">
                        <table class="table table-bordered pb-table">
                            <thead>
                                <tr>
                                    <th style="min-width:280px">Material</th>
                                    <th style="width:170px" class="text-center">Qty</th>
                                    <th style="width:90px">Satuan</th>
                                    <th style="width:140px" class="text-end">Harga</th>
                                    <th style="width:150px" class="text-end">Subtotal</th>
                                    <th style="width:60px" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="pb-lines"></tbody>
                        </table>
                    </div>
                    <div class="pb-empty d-none">Belum ada material. Klik <b>Tambah Material</b> untuk mengisi.</div>
                    <div class="mt-3">
                        <button type="button" class="as-pill-btn pb-add-line">
                            <i class="bx bx-plus me-1"></i> Tambah Material
                        </button>
                    </div>
                </div>`;
            }

            function chipHtml(id, label, on, total, qty) {
                total = Number(total) || 0;
                const hasQty = total > 0 || qty != null;
                // Item dicentang tanpa qty tersimpan: default seluruh qty SO (otomatis berkurang kalau
                // dibagi ke koli lain). Qty yang sudah tersimpan tidak diubah otomatis.
                const shown = on ? (qty != null ? qty : (total > 0 ? total : null)) : null;

                return `<span class="pb-chip-wrap" data-item="${esc(id)}" data-total="${total}">
                    <label class="pb-chip" title="${esc(label)}"><input type="checkbox" class="pb-koli-item" value="${esc(id)}" ${on ? 'checked' : ''}><span>${esc(label)}</span></label>
                    ${hasQty ? `<span class="pb-chip-qty ${on ? '' : 'd-none'}"><input type="text" inputmode="decimal" class="pb-chip-qty-input" data-auto="${qty != null ? 0 : 1}" placeholder="qty" title="Qty item ini di koli ini" value="${shown != null ? fmtQty(shown) : ''}">${total > 0 ? '<small>/ ' + fmtQty(total) + '</small>' : ''}</span>` : ''}
                </span>`;
            }

            // Isi koli: 1 chip per item di SO (+ item lama yang sudah pindah ke history, kalau ada).
            // Item yang dicentang punya isian qty, jadi 1 item bisa dibagi ke lebih dari 1 koli.
            function renderChips($k, checkedIds, extras, qtyMap) {
                const set = new Set((checkedIds || []).map(String));
                const qm = qtyMap || {};
                const q = id => (qm[id] != null && qm[id] !== '' ? Number(qm[id]) : null);
                let h = '';
                state.items.forEach(i => {
                    h += chipHtml(i.id, i.label, set.has(String(i.id)), i.qty, q(i.id));
                });
                (extras || []).forEach(e => {
                    if (!state.items.some(i => String(i.id) === String(e.staging_out_id))) {
                        h += chipHtml(e.staging_out_id, e.item_label || 'Item lain', true, 0, q(e.staging_out_id));
                    }
                });
                $k.find('.pb-chips').html(h);
            }

            const checkedItems = $k => $k.find('.pb-koli-item:checked').map(function() {
                return $(this).val();
            }).get();

            function addKoli(checkedIds, extras, qtyMap) {
                const $k = $(sectionHtml('koli'));
                renderChips($k, checkedIds, extras, qtyMap);
                const $shared = $root.find('.pb-shared');
                if ($shared.length) $k.insertBefore($shared);
                else $root.append($k);
                return $k;
            }

            function renumberKoli() {
                koliEls().each(function(i) {
                    $(this).find('.pb-koli-title').text('Koli ' + (i + 1));
                });
            }

            // Total qty tiap item yang sudah dibagikan ke koli (item yang dicentang saja).
            function itemAllocation() {
                const alloc = new Map();
                koliEls().each(function() {
                    $(this).find('.pb-chip-wrap').each(function() {
                        if (!$(this).find('.pb-koli-item').is(':checked')) return;
                        const id = String($(this).attr('data-item'));
                        const e = alloc.get(id) || {
                            count: 0,
                            sum: 0
                        };
                        e.count++;
                        e.sum += parseQty($(this).find('.pb-chip-qty-input').val());
                        alloc.set(id, e);
                    });
                });
                return alloc;
            }

            // Item yang qty di koli-koli nya tidak sama dengan qty di SO (kurang / lebih).
            function qtyIssues() {
                const alloc = itemAllocation();
                const out = [];
                state.items.forEach(i => {
                    const total = Number(i.qty) || 0;
                    const e = alloc.get(String(i.id));
                    if (!e || total <= 0) return;
                    const sum = Math.round(e.sum * 1000) / 1000;
                    const diff = Math.round((sum - total) * 1000) / 1000;
                    if (Math.abs(diff) < 0.0005) return;
                    out.push(i.label + ': ' + (diff < 0 ? 'kurang ' + fmtQty(-diff) : 'lebih ' + fmtQty(diff)) +
                        ' (' + fmtQty(sum) + ' dari ' + fmtQty(total) + ')');
                });
                return out;
            }

            // Peringatan (tidak menghalangi simpan): item yang belum masuk koli mana pun, dan qty yang belum pas.
            function updateUnassigned() {
                const $box = $('#pbUnassigned');
                if (!isMulti()) {
                    $box.addClass('d-none');
                    return;
                }
                const alloc = itemAllocation();
                const missing = state.items.filter(i => !alloc.has(String(i.id)));
                const issues = qtyIssues();

                if (!missing.length && !issues.length) {
                    $box.addClass('d-none');
                    return;
                }

                let h = '';
                if (missing.length) {
                    h += '<div><i class="bx bx-error-circle me-1"></i> Belum masuk koli mana pun: <b>' +
                        missing.map(i => esc(i.label)).join('</b>, <b>') + '</b></div>';
                }
                if (issues.length) {
                    h += '<div><i class="bx bx-error-circle me-1"></i> Qty belum pas: ' + issues.map(esc).join('; ') + '</div>';
                }
                $box.removeClass('d-none').html(h);
            }

            function recalc() {
                let total = 0;
                $root.find('.pb-koli').each(function() {
                    let sub = 0;
                    $(this).find('.pb-line').each(function() {
                        const q = parseQty($(this).find('.pb-qty').val());
                        const h = Number($(this).attr('data-harga')) || 0;
                        const s = q > 0 ? q * h : 0;
                        $(this).find('.pb-sub').text(money(s));
                        sub += s;
                    });
                    $(this).find('.pb-koli-subtotal').text('Subtotal: ' + money(sub));
                    $(this).find('.pb-empty').toggleClass('d-none', $(this).find('.pb-line').length > 0);
                    total += sub;
                });
                $('#pbTotal').text(money(total));
                refreshTiles();
            }

            function refreshMode() {
                const multi = isMulti();

                // Kembali ke 1 koli: material bersama digabung ke koli itu.
                if (!multi) {
                    const $rows = $root.find('.pb-shared .pb-line');
                    if ($rows.length && koliEls().length) {
                        $rows.appendTo(koliEls().first().find('.pb-lines'));
                    }
                }

                renumberKoli();
                $root.toggleClass('multi', multi);
                updateUnassigned();
                recalc();
            }

            // ---------- Baris material ----------
            function addLine($sec, line) {
                line = line || {};
                const matId = line.packing_material_id ? String(line.packing_material_id) : '';

                // Material aktif + (kalau perlu) material lama yang sudah nonaktif.
                const mats = state.materials.slice();
                if (matId && !mats.some(m => String(m.id) === matId)) {
                    mats.push({
                        id: line.packing_material_id,
                        nama: (line.nama_material || 'Material') + ' (nonaktif)',
                        satuan: line.satuan,
                        harga: line.harga
                    });
                }
                const matOpts = mats.map(m =>
                    `<option value="${m.id}" ${String(m.id) === matId ? 'selected' : ''}>${esc(m.nama)}</option>`
                ).join('');

                const harga = line.harga != null ? line.harga : 0;
                const matInfo = state.materials.find(m => String(m.id) === matId);
                const showNote = !!line.catatan || (!!matInfo && (matInfo.kode === CUSTOM_KODE || isManualMat(matInfo)));
                const $tr = $(`
                    <tr class="pb-line" data-line-id="${line.id || ''}" data-orig-material="${matId}"
                        data-snap-harga="${harga}" data-snap-unit="${esc(line.satuan || '')}" data-harga="${harga}">
                        <td>
                            <select class="form-select form-select-sm pb-material">
                                <option value="">- Pilih material -</option>${matOpts}
                            </select>
                            <input type="text" class="form-control form-control-sm pb-note mt-1 ${showNote ? '' : 'd-none'}"
                                maxlength="255" placeholder="Ukuran / keterangan (mis. 100x10x10 cm)" value="${esc(line.catatan || '')}">
                        </td>
                        <td>
                            <div class="input-group pb-qty-group">
                                <button type="button" class="pb-qty-btn pb-minus" tabindex="-1" title="Kurangi" onclick="window.pbStep(this, -1)">&minus;</button>
                                <input type="text" inputmode="decimal" class="form-control form-control-sm pb-qty"
                                    placeholder="0" value="${line.qty ? fmtQty(line.qty) : ''}">
                                <button type="button" class="pb-qty-btn pb-plus" tabindex="-1" title="Tambah" onclick="window.pbStep(this, 1)">+</button>
                            </div>
                        </td>
                        <td class="pb-unit text-muted">${esc(line.satuan || '-')}</td>
                        <td class="text-end pb-price">${isManualMat(matInfo) ? priceInputHtml(line.harga) : (line.harga != null ? money(line.harga) : '-')}</td>
                        <td class="text-end fw-semibold pb-sub">Rp 0</td>
                        <td class="text-center"><button type="button" class="btn btn-sm btnRemove pb-del" title="Hapus baris"><i class="bx bx-trash"></i></button></td>
                    </tr>`);
                $sec.find('.pb-lines').append($tr);
                recalc();
                return $tr;
            }

            // ---------- Muat data awal ----------
            $root.append(sectionHtml('shared'));
            const $sharedSec = $root.find('.pb-shared');
            const bill = DATA.bill;

            if (bill && bill.kolis && bill.kolis.length) {
                const multiBill = bill.kolis.length > 1;
                bill.kolis.forEach(k => {
                    const qtyMap = {};
                    (k.items || []).forEach(i => {
                        if (i.qty != null) qtyMap[i.staging_out_id] = i.qty;
                    });
                    const $k = addKoli(multiBill ? (k.items || []).map(i => i.staging_out_id) : [], multiBill ? k.items : [], qtyMap);
                    (k.lines || []).forEach(l => addLine($k, l));
                    $k.attr('data-koli-id', k.id);
                });
                (bill.shared || []).forEach(l => addLine($sharedSec, l));
            } else {
                addLine(addKoli([]));
            }
            refreshMode();
            refreshBillState();

            // ---------- Tambah cepat: tombol material, qty default, paket ----------
            const errMsg = function(xhr) {
                if (xhr.status === 0) return 'Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.';
                if (xhr.status === 419) return 'Sesi sudah habis. Muat ulang halaman lalu coba lagi.';
                if (xhr.responseJSON && xhr.responseJSON.errors) return Object.values(xhr.responseJSON.errors).flat().join('\n');
                if (xhr.responseJSON && xhr.responseJSON.message) return xhr.responseJSON.message;
                return 'Terjadi kesalahan pada server. Coba lagi beberapa saat.';
            };

            // Bagian tujuan: yang terakhir disentuh user; default koli pertama.
            function activeSec() {
                let $s = $activeSec;
                if (!$s || !$s.length || !$.contains(document.documentElement, $s[0])) $s = null;
                if ($s && $s.hasClass('pb-shared') && !isMulti()) $s = null;
                return $s || koliEls().first();
            }

            function setActive($sec) {
                $activeSec = $sec;
                refreshTiles();
            }

            // Sorot bagian aktif + badge qty tiap material di bagian itu.
            function refreshTiles() {
                const $sec = activeSec();
                const multi = isMulti();

                $root.find('.pb-koli').removeClass('pb-active');
                if (multi && $sec.length) $sec.addClass('pb-active');
                $('#pbQuickTargetWrap').toggleClass('d-none', !multi);
                if (multi && $sec.length) $('#pbQuickTarget').text($sec.find('.pb-koli-title').first().text());

                const sums = {};
                $sec.find('.pb-line').each(function() {
                    const id = String($(this).find('.pb-material').val() || '');
                    if (id) sums[id] = (sums[id] || 0) + parseQty($(this).find('.pb-qty').val());
                });
                $('#pbQuickTiles .pb-tile').each(function() {
                    const q = Math.round((sums[String($(this).data('id'))] || 0) * 1000) / 1000;
                    $(this).toggleClass('on', q > 0).find('.pb-tile-qty').text(q > 0 ? fmtQty(q) : '');
                });
            }

            function renderTiles() {
                const html = state.materials.map(m =>
                    `<button type="button" class="pb-tile ${(m.kode === CUSTOM_KODE || isManualMat(m)) ? 'pb-tile-custom' : ''}" data-id="${m.id}" data-kode="${esc(m.kode)}" title="${esc(m.nama)}${m.deskripsi ? ' - ' + esc(m.deskripsi) : ''}">
                        <span class="pb-tile-name">${esc(m.nama)}</span>
                        <span class="pb-tile-meta">${m.kode === CUSTOM_KODE ? 'Hitung dari ukuran' : isManualMat(m) ? 'Ukuran & harga manual' : money(m.harga) + (m.satuan ? ' / ' + esc(m.satuan) : '')}</span>
                        <span class="pb-tile-qty"></span>
                    </button>`
                ).join('');
                $('#pbQuickTiles').html(html || '<span class="text-muted small">Belum ada material aktif.</span>');
            }

            // Material sudah ada di bagian itu -> qty ditambah; belum -> baris baru (atau baris kosong dipakai).
            function addOrBump($sec, matId, qty) {
                matId = String(matId);
                let $tr = $sec.find('.pb-line').filter(function() {
                    return String($(this).find('.pb-material').val() || '') === matId;
                }).first();

                if ($tr.length) {
                    const next = Math.round((parseQty($tr.find('.pb-qty').val()) + qty) * 1000) / 1000;
                    $tr.find('.pb-qty').val(fmtQty(next));
                } else {
                    $tr = $sec.find('.pb-line').filter(function() {
                        return !$(this).find('.pb-material').val();
                    }).first();
                    if (!$tr.length) $tr = addLine($sec);
                    $tr.find('.pb-material').val(matId).trigger('change', ['quick']);
                    $tr.find('.pb-qty').val(fmtQty(qty));
                }
                recalc();
                return $tr;
            }

            // Bagian yang terakhir diklik / difokus jadi tujuan tombol cepat.
            $(document).on('mousedown focusin', '#pbKolis .pb-koli', function() {
                if (!$activeSec || $activeSec[0] !== this) setActive($(this));
            });

            $(document).on('click', '#pbQuickTiles .pb-tile', function() {
                if (String($(this).data('kode')) === CUSTOM_KODE) {
                    openCustom();
                    return;
                }
                const mm = state.materials.find(m => String(m.id) === String($(this).data('id')));
                if (isManualMat(mm)) {
                    openManualCustom(mm);
                    return;
                }
                addOrBump(activeSec(), $(this).data('id'), 1);
            });

            // ----- Palet / peti custom: cukup isi ukuran. Harga diisi (boleh dikosongkan) langsung di baris bill -----
            function openManualCustom(mat) {
                const calc = function() {
                    const p = parseQty($('#mcP').val());
                    const l = parseQty($('#mcL').val());
                    const t = parseQty($('#mcT').val());
                    $('#mcInfo').html(p > 0 && l > 0 && t > 0 ?
                        'Ukuran: <b>' + fmtQty(p) + ' x ' + fmtQty(l) + ' x ' + fmtQty(t) + ' cm</b>' :
                        '<span class="text-muted">Isi panjang, lebar, dan tinggi.</span>');
                };

                Swal.fire({
                    title: mat.nama + ' (custom)',
                    width: 520,
                    html: `
                        <div class="text-start">
                            <div class="row g-2">
                                <div class="col-4"><label class="form-label small mb-1">Panjang (cm)</label>
                                    <input id="mcP" type="text" inputmode="decimal" class="form-control form-control-sm"></div>
                                <div class="col-4"><label class="form-label small mb-1">Lebar (cm)</label>
                                    <input id="mcL" type="text" inputmode="decimal" class="form-control form-control-sm"></div>
                                <div class="col-4"><label class="form-label small mb-1">Tinggi (cm)</label>
                                    <input id="mcT" type="text" inputmode="decimal" class="form-control form-control-sm"></div>
                            </div>
                            <div id="mcInfo" class="pb-ck-info mt-3"></div>
                            <div class="small text-muted mt-2">Ukuran tercatat di bill sebagai keterangan.
                                Harga diisi langsung di baris bill (boleh dikosongkan).</div>
                        </div>`,
                    showCancelButton: true,
                    confirmButtonText: 'Tambahkan ke bill',
                    cancelButtonText: 'Batal',
                    focusConfirm: false,
                    didOpen: function() {
                        $('#mcP').trigger('focus');
                        $('#mcP, #mcL, #mcT').on('input', calc);
                        calc();
                    },
                    preConfirm: function() {
                        const v = {
                            p: parseQty($('#mcP').val()),
                            l: parseQty($('#mcL').val()),
                            t: parseQty($('#mcT').val())
                        };
                        if (!(v.p > 0 && v.l > 0 && v.t > 0)) {
                            Swal.showValidationMessage('Isi panjang, lebar, dan tinggi (cm).');
                            return false;
                        }
                        return v;
                    }
                }).then(function(res) {
                    if (!res.isConfirmed || !res.value) return;

                    const v = res.value;
                    const $sec = activeSec();

                    // Baris kosong dibuang dulu supaya tidak menumpuk; baris custom selalu baris baru.
                    $sec.find('.pb-line').filter(function() {
                        return !$(this).find('.pb-material').val();
                    }).remove();

                    const $tr = addLine($sec, {
                        packing_material_id: mat.id,
                        nama_material: mat.nama,
                        satuan: mat.satuan,
                        harga: null,
                        qty: 1,
                        catatan: 'Custom ' + fmtQty(v.p) + 'x' + fmtQty(v.l) + 'x' + fmtQty(v.t) + ' cm'
                    });
                    recalc();

                    // Kursor langsung ke kolom harga supaya bisa langsung diisi.
                    $tr.find('.pb-price-input').trigger('focus');
                });
            }

            // ----- Kardus custom: input cukup panjang x lebar x tinggi (cm), tanpa batas ukuran -----
            // Luas bahan = 2 x (P*L + P*T + L*T). Setara kardus = luas / 21.600 (kotak 60x60x60),
            // dibulatkan ke atas kelipatan 0,25 (minimal 0,25). Ukuran > 60 cm tetap dihitung dari luas
            // (kardus disambung). Qty kardus di baris bill masih bisa diubah kalau perlu.
            function openCustom() {
                const mat = state.materials.find(m => m.kode === CUSTOM_KODE);
                if (!mat) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Material Kardus Custom belum ada',
                        text: 'Tambahkan material berkode KRD-CUSTOM (satuan kardus, harga 1 kardus utuh) di Master Material, atau jalankan seeder kardus.'
                    });
                    return;
                }

                const harga = Number(mat.harga) || 0;

                const calc = function() {
                    const p = parseQty($('#ckP').val());
                    const l = parseQty($('#ckL').val());
                    const t = parseQty($('#ckT').val());
                    const area = 2 * (p * l + p * t + l * t);
                    const equiv = area / AREA_KARDUS;
                    const kardus = area > 0 ?
                        Math.max(0.25, Math.ceil(Math.round(equiv / 0.25 * 1e6) / 1e6) * 0.25) : 0;

                    $('#ckInfo').html(kardus > 0 ?
                        'Luas bahan: <b>' + Math.round(area).toLocaleString('id-ID') + ' cm&sup2;</b><br>' +
                        'Setara kardus utuh: <b>' + fmtQty(Math.round(equiv * 100) / 100) + '</b>' +
                        ', dihitung <b>' + fmtQty(kardus) + ' kardus</b><br>' +
                        'Biaya: <b>' + money(kardus * harga) + '</b>' :
                        '<span class="text-muted">Isi panjang, lebar, dan tinggi kotak.</span>');

                    return {
                        p: p,
                        l: l,
                        t: t,
                        kardus: kardus
                    };
                };

                Swal.fire({
                    title: 'Kardus custom',
                    width: 520,
                    html: `
                        <div class="text-start">
                            <div class="row g-2">
                                <div class="col-4"><label class="form-label small mb-1">Panjang (cm)</label>
                                    <input id="ckP" type="text" inputmode="decimal" class="form-control form-control-sm"></div>
                                <div class="col-4"><label class="form-label small mb-1">Lebar (cm)</label>
                                    <input id="ckL" type="text" inputmode="decimal" class="form-control form-control-sm"></div>
                                <div class="col-4"><label class="form-label small mb-1">Tinggi (cm)</label>
                                    <input id="ckT" type="text" inputmode="decimal" class="form-control form-control-sm"></div>
                            </div>
                            <div id="ckInfo" class="pb-ck-info mt-3"></div>
                           
                        </div>`,
                    showCancelButton: true,
                    confirmButtonText: 'Tambahkan ke bill',
                    cancelButtonText: 'Batal',
                    focusConfirm: false,
                    didOpen: function() {
                        $('#ckP').trigger('focus');
                        $('#ckP, #ckL, #ckT').on('input', calc);
                        calc();
                    },
                    preConfirm: function() {
                        const v = calc();
                        if (!(v.p > 0 && v.l > 0 && v.t > 0)) {
                            Swal.showValidationMessage('Isi panjang, lebar, dan tinggi (cm).');
                            return false;
                        }
                        return v;
                    }
                }).then(function(r) {
                    if (!r.isConfirmed || !r.value) return;

                    const v = r.value;
                    const $sec = activeSec();
                    const note = 'Custom ' + fmtQty(v.p) + 'x' + fmtQty(v.l) + 'x' + fmtQty(v.t) + ' cm';

                    // Baris kosong dibuang dulu supaya tidak menumpuk; baris custom selalu baris baru.
                    $sec.find('.pb-line').filter(function() {
                        return !$(this).find('.pb-material').val();
                    }).remove();

                    addLine($sec, {
                        packing_material_id: mat.id,
                        nama_material: mat.nama,
                        satuan: mat.satuan,
                        harga: mat.harga,
                        qty: v.kardus,
                        catatan: note
                    });
                    recalc();
                });
            }

            $('#pbCustomBtn').on('click', openCustom);

            // Enter di kolom qty -> pindah ke baris material berikutnya (baris kosong dipakai dulu).
            $(document).on('keydown', '#pbKolis .pb-qty', function(e) {
                if (e.key !== 'Enter') return;
                e.preventDefault();
                const $sec = $(this).closest('.pb-koli');
                let $tr = $sec.find('.pb-line').filter(function() {
                    return !$(this).find('.pb-material').val();
                }).first();
                if (!$tr.length) $tr = addLine($sec);
                $tr.find('.pb-material').trigger('focus');
            });

            // ----- Paket -----
            // Deskripsi paket = deskripsi material carton box yang ada di dalam paket (dari Master Material).
            const isCartonMaterial = m => /^CRTN/i.test(m.kode || '') || /carton|kardus/i.test(m.nama || '');

            function presetDesc(p) {
                const found = [];
                (p.lines || []).forEach(l => {
                    const m = state.materials.find(x => String(x.id) === String(l.material_id));
                    const d = m && isCartonMaterial(m) ? String(m.deskripsi || '').trim() : '';
                    if (d && !found.includes(d)) found.push(d);
                });
                return found.join(' + ');
            }

            function renderPresets() {
                if (!URL_PRESET_STORE) {
                    $('#pbPresetBar').remove();
                    return;
                }
                const chips = state.presets.map(p => {
                    const desc = presetDesc(p);
                    return `<span class="pb-preset" data-id="${p.id}">
                        <button type="button" class="pb-preset-apply" title="${esc(desc || 'Tambahkan isi paket ke bagian yang aktif')}">
                            <i class="bx bx-package fs-5"></i>
                            <span class="pb-preset-text">
                                <span class="pb-preset-name">${esc(p.nama)}</span>
                                ${desc ? `<span class="pb-preset-desc">${esc(desc)}</span>` : ''}
                            </span>
                        </button>
                        <button type="button" class="pb-preset-del" title="Hapus paket"><i class="bx bx-trash"></i></button>
                    </span>`;
                }).join('');
                $('#pbPresetList').html(chips ||
                    '<span class="text-muted small">Belum ada paket. Isi material, lalu klik "Simpan sebagai paket".</span>');
            }

            const findPreset = id => state.presets.find(p => String(p.id) === String(id));

            $(document).on('click', '#pbPresetList .pb-preset-apply', function() {
                const p = findPreset($(this).closest('.pb-preset').data('id'));
                if (!p) return;

                const $sec = activeSec();
                let skipped = 0;
                (p.lines || []).forEach(l => {
                    if (!state.materials.some(m => String(m.id) === String(l.material_id))) {
                        skipped++;
                        return;
                    }
                    addOrBump($sec, l.material_id, Number(l.qty) || 1);
                });

                if (skipped) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Sebagian material dilewati',
                        text: skipped + ' material di paket ini sudah nonaktif atau dihapus.',
                        timer: 2500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Paket "' + p.nama + '" ditambahkan',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });

            $('#pbPresetSave').on('click', function() {
                const merged = {};
                activeSec().find('.pb-line').each(function() {
                    const id = $(this).find('.pb-material').val();
                    const q = parseQty($(this).find('.pb-qty').val());
                    if (id && q > 0) merged[id] = (merged[id] || 0) + q;
                });
                const lines = Object.keys(merged).map(id => ({
                    material_id: Number(id),
                    qty: Math.round(merged[id] * 1000) / 1000
                }));

                if (!lines.length) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Belum ada material',
                        text: 'Isi material di bagian yang aktif dulu, lalu simpan sebagai paket.'
                    });
                    return;
                }

                const doSave = function(nama, replace) {
                    $.ajax({
                        url: URL_PRESET_STORE,
                        type: 'POST',
                        contentType: 'application/json',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        },
                        data: JSON.stringify({
                            nama: nama,
                            lines: lines,
                            replace: !!replace
                        })
                    }).done(function(res) {
                        state.presets = state.presets.filter(p => p.id !== res.preset.id).concat([res.preset])
                            .sort((a, b) => a.nama.localeCompare(b.nama));
                        renderPresets();
                        Swal.fire({
                            icon: 'success',
                            title: res.message,
                            timer: 1200,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });
                    }).fail(function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal menyimpan paket',
                            text: errMsg(xhr)
                        });
                    });
                };

                Swal.fire({
                    title: 'Simpan sebagai paket',
                    input: 'text',
                    inputLabel: 'Nama paket',
                    inputPlaceholder: 'mis. Dus kecil standar',
                    inputAttributes: {
                        maxlength: 100
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    inputValidator: v => String(v || '').trim() ? undefined : 'Nama paket wajib diisi'
                }).then(function(r) {
                    if (!r.isConfirmed) return;
                    const nama = String(r.value).trim();
                    const exist = state.presets.find(p => p.nama.toLowerCase() === nama.toLowerCase());

                    if (!exist) {
                        doSave(nama);
                        return;
                    }
                    Swal.fire({
                        icon: 'question',
                        title: 'Timpa paket "' + exist.nama + '"?',
                        text: 'Isi paket lama akan diganti dengan material yang sekarang.',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, timpa',
                        cancelButtonText: 'Batal'
                    }).then(function(c) {
                        if (c.isConfirmed) doSave(nama, true);
                    });
                });
            });

            $(document).on('click', '#pbPresetList .pb-preset-del', function() {
                const p = findPreset($(this).closest('.pb-preset').data('id'));
                if (!p || !URL_PRESET_DEL) return;

                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus paket "' + p.nama + '"?',
                    text: 'Bill yang sudah dibuat tidak terpengaruh.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545'
                }).then(function(r) {
                    if (!r.isConfirmed) return;
                    $.ajax({
                        url: URL_PRESET_DEL.replace(':id', p.id),
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json'
                        }
                    }).done(function() {
                        state.presets = state.presets.filter(x => x.id !== p.id);
                        renderPresets();
                    }).fail(function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal menghapus paket',
                            text: errMsg(xhr)
                        });
                    });
                });
            });

            renderTiles();
            renderPresets();
            refreshTiles();

            // ---------- Event ----------
            $('#pbAddKoli').on('click', function() {
                if (!isMulti()) {
                    // Koli 1 yang tadinya otomatis berisi semua item, sekarang dipilih eksplisit.
                    renderChips(koliEls().first(), state.items.map(i => i.id));
                }
                addLine(addKoli([]));
                refreshMode();
                setActive(koliEls().last());
            });

            $(document).on('click', '#pbKolis .pb-add-line', function() {
                addLine($(this).closest('.pb-koli')).find('.pb-material').trigger('focus');
            });

            $(document).on('click', '#pbKolis .pb-del', function() {
                $(this).closest('tr').remove();
                recalc();
            });

            // ----- Qty item per koli: 1 item bisa ada di lebih dari 1 koli -----
            const itemWraps = id => $root.find('.pb-koli:not(.pb-shared) .pb-chip-wrap').filter(function() {
                return String($(this).attr('data-item')) === String(id) && $(this).find('.pb-koli-item').is(':checked');
            });

            // Kalau total qty item melebihi qty SO, kurangi isian koli lain yang masih otomatis (bukan ketikan user).
            function rebalanceItem(id, $source) {
                const $wraps = itemWraps(id);
                const total = Number($wraps.first().attr('data-total')) || 0;
                if (total <= 0) return;

                const $inputs = $wraps.find('.pb-chip-qty-input');
                let sum = 0;
                $inputs.each(function() {
                    sum += parseQty($(this).val());
                });
                let excess = Math.round((sum - total) * 1000) / 1000;
                if (excess <= 0) return;

                $inputs.not($source).each(function() {
                    if (excess <= 0) return false;
                    if ($(this).attr('data-auto') !== '1') return;
                    const v = parseQty($(this).val());
                    const cut = Math.min(excess, v);
                    const rest = Math.round((v - cut) * 1000) / 1000;
                    $(this).val(rest > 0 ? fmtQty(rest) : '');
                    excess = Math.round((excess - cut) * 1000) / 1000;
                });
            }

            $(document).on('change', '#pbKolis .pb-koli-item', function() {
                const $wrap = $(this).closest('.pb-chip-wrap');
                const $qty = $wrap.find('.pb-chip-qty');
                const $inp = $qty.find('.pb-chip-qty-input');

                if ($qty.length) {
                    if (this.checked) {
                        $qty.removeClass('d-none');
                        const total = Number($wrap.attr('data-total')) || 0;
                        if (total > 0 && !$inp.val()) {
                            // Isi dengan sisa qty yang belum masuk koli lain.
                            let others = 0;
                            itemWraps($wrap.attr('data-item')).not($wrap).find('.pb-chip-qty-input').each(function() {
                                others += parseQty($(this).val());
                            });
                            const rest = Math.round((total - others) * 1000) / 1000;
                            $inp.val(rest > 0 ? fmtQty(rest) : '').attr('data-auto', '1');
                            if (!(rest > 0)) $inp.trigger('focus');
                        }
                    } else {
                        $qty.addClass('d-none');
                        $inp.val('');
                    }
                }
                updateUnassigned();
            });

            $(document).on('input', '#pbKolis .pb-chip-qty-input', function() {
                this.value = this.value.replace(/[^\d.,]/g, '');
                $(this).attr('data-auto', '0');
                rebalanceItem($(this).closest('.pb-chip-wrap').attr('data-item'), $(this));
                updateUnassigned();
            });

            $(document).on('click', '#pbKolis .pb-koli-del', function() {
                const $k = $(this).closest('.pb-koli');
                const remove = function() {
                    $k.remove();
                    refreshMode();
                };
                if ($k.find('.pb-line').length === 0) {
                    remove();
                    return;
                }
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus ' + $k.find('.pb-koli-title').text() + '?',
                    text: 'Semua material di koli ini akan dihapus.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545'
                }).then(function(r) {
                    if (r.isConfirmed) remove();
                });
            });

            // Tombol - / + : naik/turun 1 per klik, tidak boleh di bawah 0.
            // Dipanggil langsung dari atribut onclick tombol, jadi tidak bergantung
            // pada event delegation / script lain di layout.
            window.pbStep = function(btn, step) {
                const $input = $(btn).closest('.pb-qty-group').find('.pb-qty');
                const next = Math.max(0, Math.round((parseQty($input.val()) + step) * 1000) / 1000);
                $input.val(next > 0 ? fmtQty(next) : '');
                recalc();
            };

            $(document).on('input', '#pbKolis .pb-qty', recalc);

            // Harga yang diketik user (material berpenanda harga manual): langsung diformat jadi rupiah.
            $(document).on('input', '#pbKolis .pb-price-input', function() {
                const el = this;
                const raw = el.value;
                const caret = el.selectionStart == null ? raw.length : el.selectionStart;
                const digitsBefore = raw.slice(0, caret).replace(/\D/g, '').length;
                const digits = raw.replace(/\D/g, '').replace(/^0+(?=\d)/, '').slice(0, 12);

                el.value = digits ? 'Rp ' + Number(digits).toLocaleString('id-ID') : '';

                // Kursor tetap di sebelah angka yang sedang diketik.
                if (digits) {
                    let pos = 0,
                        seen = 0;
                    while (pos < el.value.length && seen < digitsBefore) {
                        if (/\d/.test(el.value[pos])) seen++;
                        pos++;
                    }
                    if (digitsBefore === 0) pos = 3;
                    try {
                        el.setSelectionRange(pos, pos);
                    } catch (e) {}
                }

                $(el).closest('tr').attr('data-harga', digits ? Number(digits) : 0);
                recalc();
            });

            $(document).on('change', '#pbKolis .pb-material', function(e, src) {
                const $tr = $(this).closest('tr');
                const id = String($(this).val() || '');

                if (id && id === $tr.attr('data-orig-material')) {
                    // Material tidak diganti: tetap pakai harga yang sudah tersimpan.
                    $tr.attr('data-harga', $tr.attr('data-snap-harga'));
                    $tr.find('.pb-unit').text($tr.attr('data-snap-unit') || '-');
                } else {
                    const m = state.materials.find(x => String(x.id) === id);
                    $tr.attr('data-harga', m ? m.harga : 0);
                    $tr.find('.pb-unit').text(m ? m.satuan : '-');
                }
                $tr.find('.pb-price').text(id ? money($tr.attr('data-harga')) : '-');

                // Material "harga manual": kolom harga jadi isian (kosong untuk material baru).
                const mSel = state.materials.find(x => String(x.id) === id);
                if (mSel && isManualMat(mSel)) {
                    const keep = id === $tr.attr('data-orig-material') ? (Number($tr.attr('data-snap-harga')) || 0) : 0;
                    $tr.attr('data-harga', keep);
                    $tr.find('.pb-price').html(priceInputHtml(keep));
                }

                // Kolom ukuran/keterangan hanya untuk Kardus Custom; material lain dibersihkan.
                const mInfo = state.materials.find(x => String(x.id) === String(id));
                const $note = $tr.find('.pb-note');
                if (mInfo && (mInfo.kode === CUSTOM_KODE || isManualMat(mInfo))) {
                    $note.removeClass('d-none');
                } else {
                    $note.val('').addClass('d-none');
                }

                // Qty otomatis 1 saat material dipilih; kursor pindah ke qty (kecuali dari tombol cepat).
                const $q = $tr.find('.pb-qty');
                if (id && !(parseQty($q.val()) > 0)) $q.val('1');
                if (id && src !== 'quick') $q.trigger('focus').select();

                recalc();
            });

            $(document).on('click', '.pb-print-trigger', function() {
                if (state.billId) window.open(URL_PRINT.replace(':id', state.billId), '_blank');
            });

            // Export Excel: mengunduh bill yang sudah tersimpan (simpan dulu kalau ada perubahan).
            $(document).on('click', '.pb-export-trigger', function() {
                if (state.billId && URL_EXPORT_BILL) window.location.href = URL_EXPORT_BILL.replace(':id', state.billId);
            });

            // Setelah tersimpan: id koli/baris & harga tersimpan diperbarui di halaman,
            // jadi tidak perlu memuat ulang dan edit berikutnya tetap benar.
            function applySaved(res) {
                const applyLines = ($sec, saved) => {
                    $sec.find('.pb-line').each(function(i) {
                        const l = (saved || [])[i];
                        if (!l) return;
                        $(this).attr({
                            'data-line-id': l.id,
                            'data-orig-material': l.packing_material_id || '',
                            'data-snap-harga': l.harga,
                            'data-snap-unit': l.satuan,
                            'data-harga': l.harga
                        });
                        $(this).find('.pb-unit').text(l.satuan || '-');
                        const $pi = $(this).find('.pb-price-input');
                        if ($pi.length) $pi.val(fmtRp(l.harga));
                        else $(this).find('.pb-price').text(money(l.harga));
                    });
                };

                koliEls().each(function(i) {
                    const k = (res.kolis || [])[i];
                    if (!k) return;
                    $(this).attr('data-koli-id', k.id);
                    applyLines($(this), k.lines);
                });
                applyLines($sharedSec, res.shared);
                recalc();
            }

            // Baris yang benar-benar kosong (tanpa material & qty) dibuang diam-diam;
            // koli yang jadi kosong ikut dibuang (selama koli lebih dari 1).
            function pruneBlank() {
                $root.find('.pb-line').each(function() {
                    if (!$(this).find('.pb-material').val() && !(parseQty($(this).find('.pb-qty').val()) > 0)) {
                        $(this).remove();
                    }
                });
                koliEls().each(function() {
                    if (isMulti() && $(this).find('.pb-line').length === 0) $(this).remove();
                });
                refreshMode();
            }

            $('#pbSave').on('click', function() {
                pruneBlank();

                const multi = isMulti();
                const kolis = [];
                const shared = [];
                let problem = '';

                const collect = function($sec, where) {
                    const out = [];
                    $sec.find('.pb-line').each(function(i) {
                        const $tr = $(this);
                        const label = where + 'baris ' + (i + 1);
                        const mat = $tr.find('.pb-material').val();
                        const qty = parseQty($tr.find('.pb-qty').val());
                        if (!problem) {
                            if (!mat) problem = label + ': pilih material.';
                            else if (!(qty > 0)) problem = label + ': qty harus lebih dari 0.';
                        }
                        // Harga hanya dikirim untuk material berpenanda "harga manual".
                        const $pi = $tr.find('.pb-price-input');
                        // Harga boleh dikosongkan (tersimpan 0).
                        const hargaManual = $pi.length ? parseHarga($pi.val()) : null;

                        out.push({
                            id: $tr.attr('data-line-id') || null,
                            material_id: mat,
                            qty: qty,
                            harga: hargaManual,
                            catatan: ($tr.find('.pb-note').val() || '').trim() || null
                        });
                    });
                    return out;
                };

                koliEls().each(function(ki) {
                    const items = multi ? checkedItems($(this)) : [];
                    if (multi && !items.length && !problem) {
                        problem = 'Koli ' + (ki + 1) + ': pilih isi koli (minimal 1 item).';
                    }
                    // Qty tiap item di koli ini (hanya item yang dicentang dan punya qty).
                    const itemQty = {};
                    if (multi) {
                        $(this).find('.pb-chip-wrap').each(function() {
                            if (!$(this).find('.pb-koli-item').is(':checked')) return;
                            const q = parseQty($(this).find('.pb-chip-qty-input').val());
                            if (q > 0) itemQty[$(this).attr('data-item')] = Math.round(q * 1000) / 1000;
                        });
                    }

                    kolis.push({
                        id: $(this).attr('data-koli-id') || null,
                        items: items,
                        item_qty: itemQty,
                        lines: collect($(this), multi ? 'Koli ' + (ki + 1) + ' ' : '')
                    });
                });

                if (multi) {
                    collect($sharedSec, 'Material bersama ').forEach(l => shared.push(l));
                }

                if (problem) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data belum lengkap',
                        text: problem
                    });
                    return;
                }

                const totalLines = shared.length + kolis.reduce((n, k) => n + k.lines.length, 0);

                // Tidak ada material sama sekali dan belum pernah ada bill:
                // tidak ada yang perlu disimpan.
                if (!totalLines && !state.billId) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Tidak ada material',
                        text: 'Belum ada material yang diisi, jadi bill tidak dibuat.',
                        timer: 1000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                    return;
                }

                const saveBtn = this;

                const send = function() {
                const $btn = $(saveBtn).prop('disabled', true);

                $.ajax({
                    url: URL_SAVE,
                    type: 'POST',
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    data: JSON.stringify({
                        so_number: state.so,
                        kolis: kolis,
                        shared: shared
                    })
                }).done(function(res) {
                    state.billId = res.bill_id || null;
                    applySaved(res);
                    refreshBillState();

                    Swal.fire({
                        icon: res.deleted ? 'info' : 'success',
                        title: res.message,
                        text: 'Total: ' + money(res.total),
                        timer: 1000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                }).fail(function(xhr) {
                    let msg = 'Terjadi kesalahan pada server. Coba lagi beberapa saat.';
                    if (xhr.status === 0) msg = 'Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.';
                    else if (xhr.status === 419) msg = 'Sesi sudah habis. Muat ulang halaman lalu coba lagi.';
                    else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal menyimpan bill',
                        text: msg
                    });
                }).always(function() {
                    $btn.prop('disabled', false);
                });
                };

                // Qty item yang dibagi ke koli belum sama dengan qty di SO: tanya dulu sebelum simpan.
                const issues = multi ? qtyIssues() : [];
                if (issues.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Qty item belum pas',
                        html: '<div class="text-start small">' + issues.map(esc).join('<br>') +
                            '</div><div class="mt-2">Qty di koli belum sama dengan qty di SO. Tetap simpan?</div>',
                        showCancelButton: true,
                        confirmButtonText: 'Tetap simpan',
                        cancelButtonText: 'Periksa lagi'
                    }).then(function(r) {
                        if (r.isConfirmed) send();
                    });
                } else {
                    send();
                }
            });
        });
    </script>
@endpush
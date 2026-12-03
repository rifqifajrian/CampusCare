@extends('layouts.app')

@section('title', 'Riwayat Pengaduan - CampusCare')

@section('content')

<style>
    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #173b70;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #64748b;
    }

    .history-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        margin-bottom: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .history-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .history-card h3 {
        color: #1e3a8a;
        margin-bottom: 10px;
    }

    .history-info {
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status.diproses {
        background: #fef3c7;
        color: #92400e;
    }

    .status.selesai {
        background: #dcfce7;
        color: #166534;
    }

    .status.ditolak {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        background: white;
        padding: 45px 20px;
        border-radius: 14px;
        text-align: center;
    }

    .empty-state .icon {
        font-size: 45px;
        margin-bottom: 15px;
    }

    .empty-state p {
        color: #64748b;
        margin: 12px 0 20px;
    }

    .btn-small {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s;
    }

    .btn-small:hover {
        background: #1e40af;
        color: white;
    }

    .btn-detail {
        margin-top: 18px;
    }

    .btn-back {
        display: inline-block;
        margin-bottom: 20px;
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<a href="{{ route('mahasiswa.dashboard') }}" class="btn-back">
    ← Kembali ke Dashboard
</a>

<div class="page-header">
    <h2>📑 Riwayat Pengaduan</h2>
    <p>Daftar laporan fasilitas kampus yang pernah kamu kirim.</p>
</div>

@if ($complaints->count() > 0)

    @foreach ($complaints as $complaint)

        @php
            $status = strtolower($complaint->status);
        @endphp

        <div class="history-card">

            <div class="history-top">

                <h3>{{ $complaint->judul }}</h3>

                <span class="status {{ $status }}">
                    {{ ucfirst($complaint->status) }}
                </span>

            </div>

            <div class="history-info">

                <div>
                    <strong>Kategori:</strong>
                    {{ $complaint->category->nama_kategori ?? '-' }}
                </div>

                <div>
                    <strong>Lokasi:</strong>
                    {{ $complaint->lokasi }}
                </div>

                <div>
                    <strong>Tanggal:</strong>
                    {{ $complaint->created_at->format('d-m-Y H:i') }}
                </div>

                <div>
                    <strong>Deskripsi:</strong>
                    {{ $complaint->deskripsi }}
                </div>

            </div>

            <a href="{{ route('mahasiswa.pengaduan.show', $complaint->id) }}"
               class="btn-small btn-detail">
                Lihat Detail →
            </a>

        </div>

    @endforeach

@else

    <div class="empty-state">

        <div class="icon">📭</div>

        <h3>Belum Ada Pengaduan</h3>

        <p>
            Kamu belum pernah mengirim pengaduan.
            Silakan buat pengaduan jika menemukan fasilitas kampus yang bermasalah.
        </p>

        <a href="{{ route('mahasiswa.pengaduan.create') }}"
           class="btn-small">
            + Buat Pengaduan
        </a>

    </div>

@endif

@endsection

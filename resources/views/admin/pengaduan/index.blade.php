@extends('layouts.app')

@section('title', 'Daftar Pengaduan - Admin CampusCare')

@section('content')

<style>
    .page-header {
        background: linear-gradient(120deg, #1e40af, #2563eb);
        color: white;
        padding: 28px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        margin-bottom: 8px;
    }

    .page-header p {
        color: #dbeafe;
    }

    .complaint-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        margin-bottom: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .complaint-card h3 {
        margin-bottom: 12px;
        color: #1e293b;
    }

    .complaint-info {
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    .complaint-description {
        margin-top: 12px;
        line-height: 1.6;
        color: #334155;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #fef3c7;
        color: #92400e;
        margin-top: 12px;
    }

    .status-diproses {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .empty-state {
        background: white;
        padding: 40px;
        border-radius: 14px;
        text-align: center;
        color: #64748b;
    }
</style>

<div class="page-header">
    <h2>📋 Daftar Pengaduan Mahasiswa</h2>
    <p>Kelola dan pantau seluruh laporan fasilitas kampus.</p>
</div>

@if ($complaints->count() > 0)

    @foreach ($complaints as $complaint)

        <div class="complaint-card">

            <h3>{{ $complaint->judul }}</h3>

            <div class="complaint-info">
                <strong>Pelapor:</strong>
                {{ $complaint->user->name ?? 'Mahasiswa' }}
                <br>

                <strong>Kategori:</strong>
                {{ $complaint->category->nama_kategori ?? '-' }}
                <br>

                <strong>Lokasi:</strong>
                {{ $complaint->lokasi }}
                <br>

                <strong>Tanggal:</strong>
                {{ $complaint->created_at->format('d-m-Y H:i') }}
            </div>

            <p class="complaint-description">
                {{ $complaint->deskripsi }}
            </p>

            <span class="status
                @if ($complaint->status == 'diproses')
                    status-diproses
                @elseif ($complaint->status == 'selesai')
                    status-selesai
                @endif
            ">
                {{ ucfirst($complaint->status) }}
            </span>

        </div>

    @endforeach

@else

    <div class="empty-state">
        <h3>Belum Ada Pengaduan</h3>
        <p>Pengaduan mahasiswa akan muncul di halaman ini.</p>
    </div>

@endif

@endsection

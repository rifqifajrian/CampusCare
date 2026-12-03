@extends('layouts.app')

@section('title', 'Detail Pengaduan - CampusCare')

@section('content')

<style>
    .detail-header {
        margin-bottom: 25px;
    }

    .detail-header h2 {
        color: #173b70;
        margin-bottom: 8px;
    }

    .detail-header p {
        color: #64748b;
    }

    .detail-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .detail-card h3 {
        color: #1e3a8a;
        margin-bottom: 18px;
    }

    .detail-row {
        margin-bottom: 16px;
        line-height: 1.7;
    }

    .detail-row strong {
        display: block;
        color: #334155;
        margin-bottom: 4px;
    }

    .detail-row span {
        color: #64748b;
    }

    .status {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 20px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: bold;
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

    .photo-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .photo-grid img {
        width: 220px;
        max-width: 100%;
        border-radius: 10px;
        object-fit: cover;
    }

    .response-item {
        padding: 15px;
        background: #f8fafc;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .response-item p {
        color: #475569;
        line-height: 1.7;
    }

    .response-item small {
        color: #94a3b8;
    }

    .btn-back {
        display: inline-block;
        margin-bottom: 20px;
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<a href="{{ route('mahasiswa.pengaduan.index') }}" class="btn-back">
    ← Kembali ke Riwayat Pengaduan
</a>

<div class="detail-header">
    <h2>📋 Detail Pengaduan</h2>
    <p>Informasi lengkap laporan fasilitas kampus kamu.</p>
</div>

<div class="detail-card">

    <h3>{{ $complaint->judul }}</h3>

    <div class="detail-row">
        <strong>Status Pengaduan</strong>

        <span class="status {{ strtolower($complaint->status) }}">
            {{ ucfirst($complaint->status) }}
        </span>
    </div>

    <div class="detail-row">
        <strong>Kategori</strong>
        <span>{{ $complaint->category->nama_kategori ?? '-' }}</span>
    </div>

    <div class="detail-row">
        <strong>Lokasi</strong>
        <span>{{ $complaint->lokasi }}</span>
    </div>

    <div class="detail-row">
        <strong>Tanggal Pengaduan</strong>
        <span>{{ $complaint->created_at->format('d-m-Y H:i') }}</span>
    </div>

    <div class="detail-row">
        <strong>Deskripsi Pengaduan</strong>
        <span>{{ $complaint->deskripsi }}</span>
    </div>

</div>

<div class="detail-card">

    <h3>📷 Foto Bukti Pengaduan</h3>

    @if ($complaint->images->count() > 0)

        <div class="photo-grid">
            @foreach ($complaint->images as $image)
                <img
                    src="{{ asset('storage/' . $image->path_foto) }}"
                    alt="Foto bukti pengaduan"
                >
            @endforeach
        </div>

    @else

        <p>Belum ada foto bukti yang diunggah.</p>

    @endif

</div>

<div class="detail-card">

    <h3>💬 Tanggapan Admin</h3>

    @if ($complaint->responses->count() > 0)

        @foreach ($complaint->responses as $response)

            <div class="response-item">

                <strong>
                    {{ $response->admin->name ?? 'Admin' }}
                </strong>

                <p>{{ $response->tanggapan }}</p>

                <small>
                    {{ $response->created_at->format('d-m-Y H:i') }}
                </small>

            </div>

        @endforeach

    @else

        <p>Belum ada tanggapan dari admin.</p>

    @endif

</div>

@endsection

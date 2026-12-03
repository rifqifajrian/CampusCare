@extends('layouts.app')

@section('title', 'Daftar Pengaduan - Admin CampusCare')

@section('content')

<style>
    .admin-page {
        max-width: 1100px;
        margin: auto;
    }

    .page-header {
        background: linear-gradient(120deg, #1e3a8a, #2563eb);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-size: 25px;
        margin-bottom: 10px;
    }

    .page-header p {
        color: #dbeafe;
        line-height: 1.6;
    }

    .back-button {
        display: inline-block;
        margin-top: 18px;
        padding: 10px 16px;
        background: rgba(255,255,255,.15);
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
    }

    .back-button:hover {
        background: rgba(255,255,255,.25);
        color: white;
    }

    .success-alert {
        background: #dcfce7;
        color: #166534;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .error-alert {
        background: #fee2e2;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .complaint-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
        border: 1px solid #f1f5f9;
    }

    .complaint-card h3 {
        color: #1e293b;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .complaint-info {
        color: #64748b;
        font-size: 14px;
        line-height: 2;
    }

    .complaint-info strong {
        color: #334155;
    }

    .complaint-description {
        margin-top: 15px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 9px;
        color: #334155;
        line-height: 1.7;
    }

    .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #fef3c7;
        color: #92400e;
        margin-top: 15px;
    }

    .status-diproses {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .admin-action {
        border-top: 1px solid #e2e8f0;
        margin-top: 22px;
        padding-top: 22px;
    }

    .admin-action h4 {
        color: #1e293b;
        margin-bottom: 18px;
        font-size: 17px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        background: white;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .save-button {
        background: #2563eb;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .save-button:hover {
        background: #1d4ed8;
    }

    .empty-state {
        background: white;
        padding: 45px 20px;
        border-radius: 15px;
        text-align: center;
        color: #64748b;
    }

    .empty-icon {
        font-size: 45px;
        margin-bottom: 15px;
    }

    @media(max-width: 600px) {
        .page-header {
            padding: 23px;
        }

        .complaint-card {
            padding: 18px;
        }
    }
</style>

<div class="admin-page">

    {{-- Header --}}
    <div class="page-header">

        <h2>📋 Daftar Pengaduan Mahasiswa</h2>

        <p>
            Kelola laporan kerusakan fasilitas kampus,
            perbarui status penanganan, dan berikan
            tanggapan kepada mahasiswa.
        </p>

        <a href="{{ route('admin.dashboard') }}" class="back-button">
            ← Kembali ke Dashboard
        </a>

    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="success-alert">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi kesalahan validasi --}}
    @if ($errors->any())
        <div class="error-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:8px 0 0 20px">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Daftar pengaduan --}}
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

                <div class="complaint-description">
                    {{ $complaint->deskripsi }}
                </div>

                {{-- Status saat ini --}}
                <span class="status
                    @if ($complaint->status == 'diproses')
                        status-diproses
                    @elseif ($complaint->status == 'selesai')
                        status-selesai
                    @endif
                ">
                    Status: {{ ucfirst($complaint->status) }}
                </span>

                {{-- Form tindak lanjut admin --}}
                <div class="admin-action">

                    <h4>⚙️ Tindak Lanjut Admin</h4>

                    <form
                        action="{{ route('admin.pengaduan.update', $complaint->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="form-group">

                            <label for="status-{{ $complaint->id }}">
                                Status Pengaduan
                            </label>

                            <select
                                name="status"
                                id="status-{{ $complaint->id }}"
                                class="form-control"
                                required>

                                <option value="diajukan"
                                    {{ $complaint->status == 'diajukan' ? 'selected' : '' }}>
                                    Diajukan
                                </option>

                                <option value="diproses"
                                    {{ $complaint->status == 'diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="selesai"
                                    {{ $complaint->status == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="tanggapan-{{ $complaint->id }}">
                                Tanggapan Admin
                            </label>

                            <textarea
                                name="tanggapan"
                                id="tanggapan-{{ $complaint->id }}"
                                class="form-control"
                                placeholder="Tuliskan tanggapan atau informasi penanganan pengaduan..."></textarea>

                        </div>

                        <button type="submit" class="save-button">
                            💾 Simpan Perubahan
                        </button>

                    </form>

                </div>

            </div>

        @endforeach

    @else

        <div class="empty-state">

            <div class="empty-icon">📭</div>

            <h3>Belum Ada Pengaduan</h3>

            <p>
                Pengaduan mahasiswa akan muncul
                di halaman ini.
            </p>

        </div>

    @endif

</div>

@endsection

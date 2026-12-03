@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa - CampusCare')

@section('content')

<style>
    .welcome-box {
        background: linear-gradient(120deg, #2563eb, #1e40af);
        color: white;
        padding: 35px;
        border-radius: 18px;
        margin-bottom: 25px;
    }

    .welcome-box h2 {
        font-size: 25px;
        margin-bottom: 12px;
    }

    .welcome-box p {
        color: #dbeafe;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 23px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .stat-icon {
        font-size: 28px;
        margin-bottom: 15px;
    }

    .stat-card h3 {
        font-size: 27px;
        margin-bottom: 7px;
    }

    .stat-card p {
        color: #64748b;
        font-size: 13px;
    }

    .menu-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .menu-card h3 {
        margin-bottom: 12px;
    }

    .menu-card p {
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .btn-small {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .btn-small:hover {
        background: #1e40af;
        color: white;
    }

    .btn-history {
        background: #64748b;
    }

    .btn-history:hover {
        background: #475569;
    }

    .btn-notification {
        background: #0891b2;
    }

    .btn-notification:hover {
        background: #0e7490;
    }

    .success-alert {
        background: #dcfce7;
        color: #166534;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .logout-button {
        max-width: 180px;
        width: 100%;
        background: #dc2626;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .logout-button:hover {
        background: #b91c1c;
    }

    @media(max-width:700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@if (session('success'))
    <div class="success-alert">
        {{ session('success') }}
    </div>
@endif

{{-- Sambutan Mahasiswa --}}
<div class="welcome-box">
    <h2>
        Halo, {{ Auth::user()->name }}! 👋
    </h2>

    <p>
        Selamat datang di CampusCare.
        Laporkan kerusakan fasilitas kampus dan
        pantau perkembangan pengaduan kamu di sini.
    </p>
</div>

{{-- Statistik Pengaduan --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <h3>{{ $totalPengaduan }}</h3>
        <p>Total Pengaduan</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <h3>{{ $pengaduanDiproses }}</h3>
        <p>Sedang Diproses</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <h3>{{ $pengaduanSelesai }}</h3>
        <p>Pengaduan Selesai</p>
    </div>

</div>

{{-- Buat Pengaduan --}}
<div class="menu-card">
    <h3>📢 Buat Pengaduan Baru</h3>

    <p>
        Temukan fasilitas kampus yang rusak?
        Segera laporkan agar dapat ditindaklanjuti
        oleh pihak pengelola kampus.
    </p>

    <a href="{{ route('mahasiswa.pengaduan.create') }}"
       class="btn-small">
        + Buat Pengaduan
    </a>
</div>

{{-- Riwayat Pengaduan --}}
<div class="menu-card">
    <h3>📑 Riwayat Pengaduan</h3>

    <p>
        Lihat daftar pengaduan, status penanganan,
        dan tanggapan dari admin.
    </p>

    <a href="{{ route('mahasiswa.pengaduan.index') }}"
       class="btn-small btn-history">
        Lihat Riwayat Pengaduan
    </a>
</div>

{{-- Notifikasi --}}
<div class="menu-card">
    <h3>🔔 Notifikasi</h3>

    <p>
        Lihat pemberitahuan terbaru mengenai perubahan
        status pengaduan dan tanggapan dari Admin.
    </p>

    <a href="{{ route('mahasiswa.notifications') }}"
       class="btn-small btn-notification">
        Lihat Notifikasi
    </a>
</div>

{{-- Logout --}}
<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="logout-button">
        Logout
    </button>
</form>

@endsection

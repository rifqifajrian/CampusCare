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
    }

    @media(max-width:700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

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

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <h3>0</h3>
        <p>Total Pengaduan</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <h3>0</h3>
        <p>Sedang Diproses</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <h3>0</h3>
        <p>Pengaduan Selesai</p>
    </div>

</div>

<div class="menu-card">

    <h3>📢 Buat Pengaduan Baru</h3>

    <p>
        Temukan fasilitas kampus yang rusak?
        Segera laporkan agar dapat ditindaklanjuti
        oleh pihak pengelola kampus.
    </p>

    <span class="btn-small">
        Fitur segera tersedia
    </span>

</div>

<div class="menu-card">

    <h3>📑 Riwayat Pengaduan</h3>

    <p>
        Nantinya kamu dapat melihat daftar pengaduan,
        status penanganan, dan tanggapan dari admin.
    </p>

    <span class="btn-small">
        Fitur segera tersedia
    </span>

</div>

<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn"
        style="max-width:180px;background:#dc2626">
        Logout
    </button>
</form>

@endsection

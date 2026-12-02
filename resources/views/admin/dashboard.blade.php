@extends('layouts.app')

@section('title', 'Dashboard Admin - CampusCare')

@section('content')

<style>
    .admin-header {
        background: linear-gradient(120deg, #1e3a8a, #2563eb);
        padding: 35px;
        border-radius: 18px;
        color: white;
        margin-bottom: 25px;
    }

    .admin-header h2 {
        margin-bottom: 12px;
    }

    .admin-header p {
        color: #dbeafe;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .admin-stat {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .admin-stat .icon {
        font-size: 27px;
        margin-bottom: 12px;
    }

    .admin-stat h3 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .admin-stat p {
        color: #64748b;
        font-size: 13px;
    }

    .admin-menu {
        background: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    @media(max-width:800px) {
        .admin-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:480px) {
        .admin-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="admin-header">

    <h2>Dashboard Administrator 🛠️</h2>

    <p>
        Selamat datang, {{ Auth::user()->name }}.
        Kelola pengaduan dan fasilitas kampus
        melalui sistem CampusCare.
    </p>

</div>

<div class="admin-stats">

    <div class="admin-stat">
        <div class="icon">📋</div>
        <h3>0</h3>
        <p>Total Pengaduan</p>
    </div>

    <div class="admin-stat">
        <div class="icon">⏳</div>
        <h3>0</h3>
        <p>Menunggu</p>
    </div>

    <div class="admin-stat">
        <div class="icon">🔄</div>
        <h3>0</h3>
        <p>Diproses</p>
    </div>

    <div class="admin-stat">
        <div class="icon">✅</div>
        <h3>0</h3>
        <p>Selesai</p>
    </div>

</div>

<div class="admin-menu">

    <h3>📢 Manajemen Pengaduan</h3>

    <p style="margin-top:12px;color:#64748b">
        Admin dapat melihat seluruh laporan
        kerusakan fasilitas kampus dan mengubah
        status penanganannya.
    </p>

</div>

<div class="admin-menu">

    <h3>📁 Manajemen Kategori</h3>

    <p style="margin-top:12px;color:#64748b">
        Kelola kategori fasilitas seperti AC,
        toilet, Wi-Fi, meja, kursi, dan laboratorium.
    </p>

</div>

<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="btn"
        style="max-width:180px;background:#dc2626">
        Logout
    </button>
</form>

@endsection

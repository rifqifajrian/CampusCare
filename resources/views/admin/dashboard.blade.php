@extends('layouts.app')

@section('title', 'Dashboard Admin - CampusCare')

@section('content')

<style>
    .admin-dashboard {
        max-width: 1200px;
        margin: auto;
    }

    .admin-header {
        background: linear-gradient(120deg, #172554, #2563eb);
        padding: 35px;
        border-radius: 18px;
        color: white;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .admin-header h2 {
        font-size: 27px;
        margin-bottom: 12px;
    }

    .admin-header p {
        color: #dbeafe;
        line-height: 1.6;
    }

    .header-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 17px;
        margin-bottom: 28px;
    }

    .admin-stat {
        background: white;
        padding: 23px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
        border: 1px solid #f1f5f9;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 12px;
        font-size: 23px;
    }

    .icon-blue { background: #dbeafe; }
    .icon-yellow { background: #fef3c7; }
    .icon-purple { background: #ede9fe; }
    .icon-green { background: #dcfce7; }

    .admin-stat h3 {
        font-size: 29px;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .admin-stat p {
        color: #64748b;
        font-size: 13px;
    }

    .section-title {
        margin-bottom: 15px;
        color: #1e293b;
        font-size: 19px;
    }

    .admin-menu-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .admin-menu {
        background: white;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 15px rgba(0,0,0,.04);
    }

    .menu-icon {
        font-size: 30px;
        margin-bottom: 15px;
    }

    .admin-menu h3 {
        color: #1e293b;
        margin-bottom: 10px;
    }

    .admin-menu p {
        color: #64748b;
        line-height: 1.6;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .admin-button {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .admin-button:hover {
        background: #1d4ed8;
        color: white;
    }

    .button-gray {
        background: #64748b;
    }

    .button-gray:hover {
        background: #475569;
    }

    .admin-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        background: white;
        padding: 20px;
        border-radius: 14px;
        margin-top: 20px;
    }

    .admin-footer p {
        color: #64748b;
        font-size: 13px;
    }

    .logout-button {
        background: #dc2626;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    .logout-button:hover {
        background: #b91c1c;
    }

    @media(max-width: 850px) {
        .admin-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .admin-stats,
        .admin-menu-grid {
            grid-template-columns: 1fr;
        }

        .admin-header {
            padding: 25px;
        }

        .admin-header h2 {
            font-size: 22px;
        }

        .admin-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="admin-dashboard">

    {{-- Header --}}
    <div class="admin-header">

        <span class="header-label">
            ADMINISTRATOR PANEL
        </span>

        <h2>
            Selamat Datang, {{ Auth::user()->name }} 👋
        </h2>

        <p>
            Selamat datang di dashboard CampusCare.
            Pantau laporan mahasiswa dan kelola
            fasilitas kampus melalui halaman ini.
        </p>

    </div>

    {{-- Statistik --}}
    <h3 class="section-title">
        📊 Ringkasan Pengaduan
    </h3>

    <div class="admin-stats">

        <div class="admin-stat">
            <div class="stat-top">
                <div class="stat-icon icon-blue">📋</div>
            </div>

            <h3>{{ $totalPengaduan }}</h3>
            <p>Total Pengaduan</p>
        </div>

        <div class="admin-stat">
            <div class="stat-top">
                <div class="stat-icon icon-yellow">⏳</div>
            </div>

            <h3>{{ $pengaduanMenunggu }}</h3>
            <p>Menunggu Penanganan</p>
        </div>

        <div class="admin-stat">
            <div class="stat-top">
                <div class="stat-icon icon-purple">🔄</div>
            </div>

            <h3>{{ $pengaduanDiproses }}</h3>
            <p>Sedang Diproses</p>
        </div>

        <div class="admin-stat">
            <div class="stat-top">
                <div class="stat-icon icon-green">✅</div>
            </div>

            <h3>{{ $pengaduanSelesai }}</h3>
            <p>Pengaduan Selesai</p>
        </div>

    </div>

    {{-- Menu Admin --}}
    <h3 class="section-title">
        ⚙️ Menu Manajemen
    </h3>

    <div class="admin-menu-grid">

        <div class="admin-menu">

            <div class="menu-icon">📢</div>

            <h3>Manajemen Pengaduan</h3>

            <p>
                Lihat seluruh laporan mahasiswa,
                periksa kerusakan fasilitas kampus,
                dan tindak lanjuti setiap pengaduan.
            </p>

            <a href="{{ route('admin.pengaduan.index') }}"
               class="admin-button">
                Lihat Semua Pengaduan →
            </a>

        </div>

        <div class="admin-menu">

            <div class="menu-icon">📁</div>

            <h3>Manajemen Kategori</h3>

            <p>
                Kelola kategori pengaduan seperti
                kerusakan toilet, ruang kelas,
                Wi-Fi, listrik, dan laboratorium.
            </p>

            <span class="admin-button button-gray">
                Segera Dikembangkan
            </span>

        </div>

    </div>

    {{-- Footer --}}
    <div class="admin-footer">

        <div>
            <strong>CampusCare Administrator</strong>
            <p>Kelola fasilitas kampus dengan lebih mudah.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>

    </div>

</div>

@endsection

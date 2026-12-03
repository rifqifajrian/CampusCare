@extends('layouts.app')

@section('title', 'Notifikasi - CampusCare')

@section('content')

<style>
    .notification-container {
        max-width: 1000px;
        margin: auto;
    }

    .notification-header {
        background: linear-gradient(120deg, #172554, #2563eb);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .notification-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        gap: 15px;
        align-items: flex-start;
    }

    .notification-icon {
        background: #dbeafe;
        color: #2563eb;
        padding: 12px;
        border-radius: 50%;
        font-size: 22px;
    }

    .notification-content {
        flex: 1;
    }

    .notification-content h3 {
        margin: 0 0 8px;
        color: #172554;
        font-size: 17px;
    }

    .notification-content p {
        color: #64748b;
        margin: 0 0 10px;
    }

    .notification-date {
        font-size: 12px;
        color: #94a3b8;
    }

    .empty-notification {
        background: white;
        padding: 45px 20px;
        text-align: center;
        border-radius: 12px;
        color: #64748b;
    }

    .back-button {
        display: inline-block;
        margin-bottom: 20px;
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<div class="notification-container">

    <a href="{{ route('mahasiswa.dashboard') }}" class="back-button">
        ← Kembali ke Dashboard
    </a>

    <div class="notification-header">
        <h2>Notifikasi</h2>
        <p>Informasi terbaru mengenai pengaduan fasilitas kampus kamu.</p>
    </div>

    @forelse ($notifications as $notification)
        <div class="notification-card">
            <div class="notification-icon">🔔</div>

            <div class="notification-content">
                <h3>
                    {{ $notification->data['judul'] ?? 'Notifikasi CampusCare' }}
                </h3>

                <p>
                    {{ $notification->data['pesan'] ?? 'Ada pembaruan pengaduan.' }}
                </p>

                <div class="notification-date">
                    {{ $notification->created_at->format('d M Y, H:i') }}
                </div>
            </div>
        </div>
    @empty
        <div class="empty-notification">
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi pembaruan pengaduan akan muncul di halaman ini.</p>
        </div>
    @endforelse

</div>

@endsection

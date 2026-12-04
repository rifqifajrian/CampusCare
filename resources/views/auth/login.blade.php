
@extends('layouts.app')

@section('title', 'Login - CampusCare')

@section('content')

<style>
    .cc-page {
        min-height: 100vh;
        padding: 35px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        background:
            radial-gradient(circle at 10% 10%, #dbeafe 0, transparent 30%),
            radial-gradient(circle at 90% 90%, #e0e7ff 0, transparent 30%),
            #f5f7fc;
        font-family: Arial, sans-serif;
    }

    .cc-card {
        width: 100%;
        max-width: 960px;
        min-height: 550px;
        display: grid;
        grid-template-columns: 42% 58%;
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 18px 55px rgba(30, 64, 175, .12);
    }

    /* PANEL BRAND */
    .cc-left {
        position: relative;
        padding: 38px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: white;
        background: linear-gradient(150deg, #172554, #1e40af);
        overflow: hidden;
    }

    .cc-left::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.12);
        right: -150px;
        top: 80px;
    }

    .cc-left::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(96,165,250,.09);
        left: -120px;
        bottom: 50px;
    }

    .cc-brand,
    .cc-left-content,
    .cc-left-footer {
        position: relative;
        z-index: 1;
    }

    .cc-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .cc-brand-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255,255,255,.15);
        font-size: 23px;
    }

    .cc-left-content {
        margin: 35px 0;
    }

    .cc-label {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        background: rgba(255,255,255,.12);
        color: #bfdbfe;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
    }

    .cc-left-content h1 {
        margin: 19px 0 13px;
        color: #fff;
        font-size: 32px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .cc-left-content > p {
        color: #dbeafe;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    .cc-illustration {
        width: 100%;
        max-width: 270px;
        display: block;
        margin: 25px auto 28px;
    }

    .cc-benefits {
        display: grid;
        gap: 13px;
    }

    .cc-benefit {
        display: flex;
        align-items: center;
        gap: 11px;
        color: #eff6ff;
        font-size: 12px;
    }

    .cc-benefit-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: rgba(255,255,255,.14);
    }

    .cc-left-footer {
        color: #bfdbfe;
        font-size: 10px;
    }

    /* PANEL LOGIN */
    .cc-right {
        padding: 50px 65px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .cc-login {
        width: 100%;
        max-width: 365px;
    }

    .cc-login-top {
        margin-bottom: 30px;
    }

    .cc-login-top .cc-small {
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.3px;
        margin-bottom: 12px;
    }

    .cc-login-top h2 {
        margin: 0 0 10px;
        color: #172554;
        font-size: 29px;
        font-weight: 800;
    }

    .cc-login-top p {
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    .cc-alert {
        padding: 12px 14px;
        margin-bottom: 18px;
        border-radius: 9px;
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
        font-size: 12px;
    }

    .cc-field {
        margin-bottom: 20px;
    }

    .cc-field label {
        display: block;
        margin-bottom: 9px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .cc-input {
        position: relative;
    }

    .cc-input-icon {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 15px;
        pointer-events: none;
    }

    .cc-input input {
        width: 100%;
        height: 48px;
        padding: 0 14px 0 43px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        outline: none;
        background: #f8fafc;
        color: #172554;
        font-size: 13px;
        box-sizing: border-box;
        transition: .2s;
    }

    .cc-input input:focus {
        border-color: #3b82f6;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(59,130,246,.10);
    }

    .cc-remember {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 2px 0 23px;
        color: #64748b;
        font-size: 12px;
        cursor: pointer;
    }

    .cc-remember input {
        accent-color: #2563eb;
        width: 15px;
        height: 15px;
    }

    .cc-button {
        width: 100%;
        height: 49px;
        border: 0;
        border-radius: 9px;
        background: #2563eb;
        color: white;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .cc-button:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 7px 18px rgba(37,99,235,.2);
    }

    .cc-register {
        margin-top: 24px;
        text-align: center;
        color: #64748b;
        font-size: 12px;
    }

    .cc-register a {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .cc-register a:hover {
        text-decoration: underline;
    }

    .cc-security {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        margin-top: 34px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
        color: #94a3b8;
        font-size: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 760px) {
        .cc-page {
            padding: 18px 12px;
        }

        .cc-card {
            max-width: 470px;
            grid-template-columns: 1fr;
        }

        .cc-left {
            padding: 27px 30px;
        }

        .cc-left-content {
            margin: 28px 0 15px;
        }

        .cc-left-content h1 {
            font-size: 25px;
        }

        .cc-illustration {
            max-width: 190px;
            margin: 15px auto;
        }

        .cc-benefits {
            gap: 9px;
        }

        .cc-left-footer {
            margin-top: 22px;
        }

        .cc-right {
            padding: 38px 28px;
        }
    }
</style>

<div class="cc-page">

    <div class="cc-card">

        <!-- BAGIAN KIRI -->
        <section class="cc-left">

            <div class="cc-brand">
                <div class="cc-brand-icon">🏫</div>
                <span>CampusCare</span>
            </div>

            <div class="cc-left-content">

                <span class="cc-label">
                    SISTEM PENGADUAN KAMPUS
                </span>

                <h1>
                    Peduli Kampus,<br>
                    Laporkan dengan Mudah.
                </h1>

                <p>
                    Sampaikan laporan kerusakan dan permasalahan
                    fasilitas kampus. Pantau proses penanganannya
                    melalui satu platform.
                </p>

                <svg class="cc-illustration"
                     viewBox="0 0 320 170"
                     xmlns="http://www.w3.org/2000/svg">

                    <path d="M20 150 H300"
                          stroke="#93c5fd"
                          stroke-width="2"
                          stroke-linecap="round"/>

                    <path d="M65 70 L160 22 L255 70 Z"
                          fill="#bfdbfe"/>

                    <rect x="80" y="70" width="160" height="80"
                          rx="4" fill="#eff6ff"/>

                    <rect x="139" y="102" width="42" height="48"
                          rx="3" fill="#60a5fa"/>

                    <rect x="94" y="85" width="28" height="25"
                          rx="3" fill="#60a5fa"/>

                    <rect x="198" y="85" width="28" height="25"
                          rx="3" fill="#60a5fa"/>

                    <path d="M145 150 V120 Q160 102 175 120 V150"
                          fill="#1d4ed8"/>

                    <path d="M160 22 V10"
                          stroke="#dbeafe"
                          stroke-width="3"/>

                    <circle cx="160" cy="8" r="5"
                            fill="#bfdbfe"/>

                    <path d="M45 150 V105 M35 116 L45 100 L55 116"
                          stroke="#93c5fd"
                          stroke-width="3"
                          fill="none"
                          stroke-linecap="round"/>

                    <path d="M275 150 V105 M265 116 L275 100 L285 116"
                          stroke="#93c5fd"
                          stroke-width="3"
                          fill="none"
                          stroke-linecap="round"/>

                </svg>

                <div class="cc-benefits">

                    <div class="cc-benefit">
                        <span class="cc-benefit-icon">✓</span>
                        <span>Pelaporan fasilitas lebih mudah</span>
                    </div>

                    <div class="cc-benefit">
                        <span class="cc-benefit-icon">↗</span>
                        <span>Pemantauan status pengaduan</span>
                    </div>

                    <div class="cc-benefit">
                        <span class="cc-benefit-icon">♧</span>
                        <span>Informasi tanggapan dari Admin</span>
                    </div>

                </div>

            </div>

            <div class="cc-left-footer">
                © {{ date('Y') }} CampusCare · Layanan Fasilitas Kampus
            </div>

        </section>

        <!-- BAGIAN KANAN -->
        <section class="cc-right">

            <div class="cc-login">

                <div class="cc-login-top">
                    <div class="cc-small">
                        PORTAL CAMPUSCARE
                    </div>

                    <h2>Selamat Datang!</h2>

                    <p>
                        Masuk ke akun Anda untuk menggunakan
                        layanan pengaduan fasilitas kampus.
                    </p>
                </div>

                @if($errors->any())
                    <div class="cc-alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="cc-field">
                        <label for="email">Alamat Email</label>

                        <div class="cc-input">
                            <span class="cc-input-icon">✉</span>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                placeholder="Masukkan email Anda"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                            >
                        </div>
                    </div>

                    <div class="cc-field">
                        <label for="password">Password</label>

                        <div class="cc-input">
                            <span class="cc-input-icon">●</span>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                        </div>
                    </div>

                    <label class="cc-remember">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        Ingat saya
                    </label>

                    <button type="submit" class="cc-button">
                        Masuk ke CampusCare →
                    </button>

                </form>

                <div class="cc-register">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">
                        Daftar sekarang
                    </a>
                </div>

                <div class="cc-security">
                    <span>🔒</span>
                    <span>Area akses pengguna CampusCare</span>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection

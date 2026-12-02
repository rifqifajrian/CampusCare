
@extends('layouts.app')

@section('title', 'Registrasi - CampusCare')

@section('content')

<div class="auth-card">

    <div style="text-align:center;margin-bottom:25px">
        <div style="font-size:45px">🏫</div>

        <h2>Buat Akun CampusCare</h2>

        <p class="subtitle">
            Daftarkan akun untuk mulai menggunakan layanan pengaduan kampus.
        </p>
    </div>

    @if($errors->any())
        <div class="alert error">
            <ul style="margin:0;padding-left:20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>

            <input
                type="text"
                name="name"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>

            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password"
                required
            >
        </div>

        <button type="submit" class="btn">
            Daftar Sekarang
        </button>
    </form>

    <div class="auth-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">
            Login sekarang
        </a>
    </div>

</div>

@endsection

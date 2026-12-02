@extends('layouts.app')

@section('title', 'Login - CampusCare')

@section('content')

<div class="auth-card">

    <div style="text-align:center;margin-bottom:25px">
        <div style="font-size:45px">🏫</div>

        <h2>Selamat Datang!</h2>

        <p class="subtitle">
            Login untuk mengakses layanan pengaduan
            fasilitas kampus.
        </p>
    </div>

    @if($errors->any())
        <div class="alert error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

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
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="form-group">
            <label style="font-weight:400">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    style="width:auto"
                >
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn">
            Login Sekarang
        </button>
    </form>

    <div class="auth-link">
        Belum punya akun?
        <a href="{{ route('register') }}">
            Daftar sekarang
        </a>
    </div>

</div>

@endsection

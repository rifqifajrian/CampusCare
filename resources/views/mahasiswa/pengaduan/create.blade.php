<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - CampusCare</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f3f6fb;
            color: #263445;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            padding: 25px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 8px;
            color: #173b70;
        }

        .header p {
            color: #718096;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce5;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        button, .back-button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #1d4ed8;
            color: white;
        }

        .back-button {
            background: #e5eaf2;
            color: #334155;
        }

        button:hover {
            background: #173b70;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Buat Pengaduan</h1>
        <p>Sampaikan laporan kerusakan atau masalah fasilitas kampus.</p>
    </div>

    <div class="form-card">

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswa.pengaduan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="judul">Judul Pengaduan</label>
                <input type="text" id="judul" name="judul"
                    value="{{ old('judul') }}"
                    placeholder="Contoh: Kursi ruang kelas rusak"
                    required>
            </div>

            <div class="form-group">
                <label for="category_id">Kategori Pengaduan</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Kejadian</label>
                <input type="text" id="lokasi" name="lokasi"
                    value="{{ old('lokasi') }}"
                    placeholder="Contoh: Gedung C, Ruang 203"
                    required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Pengaduan</label>
                <textarea id="deskripsi" name="deskripsi"
                    placeholder="Jelaskan masalah fasilitas yang ditemukan..."
                    required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="foto">Foto Bukti (Opsional)</label>
                <input type="file" id="foto" name="foto"
                    accept=".jpg,.jpeg,.png">
                <small>Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
            </div>

            <div class="button-group">
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="back-button">Kembali</a>

                <button type="submit">Kirim Pengaduan</button>
            </div>

        </form>
    </div>
</div>
</body>
</html>

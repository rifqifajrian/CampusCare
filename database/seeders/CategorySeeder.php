<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Kerusakan Ruang Kelas',
                'deskripsi' => 'Pengaduan terkait meja, kursi, papan tulis, dan fasilitas ruang kelas.',
                'aktif' => true,
            ],
            [
                'nama_kategori' => 'Kerusakan Toilet',
                'deskripsi' => 'Pengaduan terkait toilet, wastafel, dan saluran air.',
                'aktif' => true,
            ],
            [
                'nama_kategori' => 'Fasilitas Laboratorium',
                'deskripsi' => 'Pengaduan terkait alat dan fasilitas laboratorium.',
                'aktif' => true,
            ],
            [
                'nama_kategori' => 'Wi-Fi dan Jaringan',
                'deskripsi' => 'Pengaduan terkait koneksi internet dan jaringan kampus.',
                'aktif' => true,
            ],
            [
                'nama_kategori' => 'Kerusakan Listrik',
                'deskripsi' => 'Pengaduan terkait lampu, stop kontak, dan instalasi listrik.',
                'aktif' => true,
            ],
            [
                'nama_kategori' => 'Kebersihan Lingkungan',
                'deskripsi' => 'Pengaduan terkait sampah dan kebersihan area kampus.',
                'aktif' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                $category
            );
        }
    }
}

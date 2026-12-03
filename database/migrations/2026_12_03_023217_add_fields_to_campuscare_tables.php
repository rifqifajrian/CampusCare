
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Melengkapi tabel categories
        Schema::table('categories', function (Blueprint $table) {
            $table->string('nama_kategori')->unique();
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
        });

        // Melengkapi tabel complaints
        Schema::table('complaints', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('judul');
            $table->string('lokasi');
            $table->text('deskripsi');
            $table->string('status')->default('diajukan');
        });

        // Melengkapi tabel complaint_images
        Schema::table('complaint_images', function (Blueprint $table) {
            $table->foreignId('complaint_id')->constrained()->cascadeOnDelete();
            $table->string('path_foto');
        });

        // Melengkapi tabel complaint_responses
        Schema::table('complaint_responses', function (Blueprint $table) {
            $table->foreignId('complaint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->text('tanggapan');
        });
    }

    public function down(): void
    {
        Schema::table('complaint_responses', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->dropForeign(['complaint_id']);
            $table->dropColumn(['admin_id', 'complaint_id', 'tanggapan']);
        });

        Schema::table('complaint_images', function (Blueprint $table) {
            $table->dropForeign(['complaint_id']);
            $table->dropColumn(['complaint_id', 'path_foto']);
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'user_id', 'category_id', 'judul',
                'lokasi', 'deskripsi', 'status'
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['nama_kategori']);
            $table->dropColumn(['nama_kategori', 'deskripsi', 'aktif']);
        });
    }
};

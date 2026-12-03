<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    // Menampilkan formulir pengaduan
    public function create()
    {
        $categories = Category::where('aktif', true)
            ->orderBy('nama_kategori')
            ->get();

        return view('mahasiswa.pengaduan.create', compact('categories'));
    }

    // Menyimpan pengaduan mahasiswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $complaint = Complaint::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'judul' => $validated['judul'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'status' => 'diajukan',
        ]);

        // Menyimpan foto jika mahasiswa mengunggahnya
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')
                ->store('pengaduan', 'public');

            $complaint->images()->create([
                'path_foto' => $path,
            ]);
        }

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }
}

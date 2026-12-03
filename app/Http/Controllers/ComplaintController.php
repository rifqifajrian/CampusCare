<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    // Menampilkan dashboard mahasiswa
    public function dashboard()
    {
        $userId = Auth::id();

        // Menghitung seluruh pengaduan
        $totalPengaduan = Complaint::where('user_id', $userId)
            ->count();

        // Menghitung pengaduan yang sedang diproses
        $pengaduanDiproses = Complaint::where('user_id', $userId)
            ->where('status', 'diproses')
            ->count();

        // Menghitung pengaduan yang sudah selesai
        $pengaduanSelesai = Complaint::where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        return view('mahasiswa.dashboard', compact(
            'totalPengaduan',
            'pengaduanDiproses',
            'pengaduanSelesai'
        ));
    }

    // Menampilkan formulir pengaduan
    public function create()
    {
        $categories = Category::where('aktif', true)
            ->orderBy('nama_kategori')
            ->get();

        return view(
            'mahasiswa.pengaduan.create',
            compact('categories')
        );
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

    // Menampilkan riwayat pengaduan mahasiswa
    public function index()
    {
        $complaints = Complaint::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'mahasiswa.pengaduan.index',
            compact('complaints')
        );
    }

    // Menampilkan detail pengaduan mahasiswa
    public function show($id)
    {
        $complaint = Complaint::with([
            'category',
            'images',
            'responses.admin'
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view(
            'mahasiswa.pengaduan.show',
            compact('complaint')
        );
    }
}

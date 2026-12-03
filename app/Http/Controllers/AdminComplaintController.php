<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Notifications\ComplaintStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminComplaintController extends Controller
{
    public function dashboard()
    {
        $totalPengaduan = Complaint::count();
        $pengaduanMenunggu = Complaint::where('status', 'diajukan')->count();
        $pengaduanDiproses = Complaint::where('status', 'diproses')->count();
        $pengaduanSelesai = Complaint::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'totalPengaduan',
            'pengaduanMenunggu',
            'pengaduanDiproses',
            'pengaduanSelesai'
        ));
    }

    public function index()
    {
        $complaints = Complaint::with(['user', 'category'])
            ->latest()
            ->get();

        return view('admin.pengaduan.index', compact('complaints'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:diajukan,diproses,selesai',
            'tanggapan' => 'nullable|string',
        ]);

        $complaint = Complaint::with('user')->findOrFail($id);

        $complaint->update([
            'status' => $validated['status'],
        ]);

        if (!empty($validated['tanggapan'])) {
            $complaint->responses()->create([
                'admin_id' => Auth::id(),
                'tanggapan' => $validated['tanggapan'],
            ]);
        }

        // Membuat pesan notifikasi
        $pesan = 'Status pengaduan "' . $complaint->judul .
            '" telah diperbarui menjadi ' . $complaint->status . '.';

        if (!empty($validated['tanggapan'])) {
            $pesan .= ' Tanggapan Admin: ' . $validated['tanggapan'];
        }

        // Mengirim notifikasi kepada mahasiswa
        $complaint->user->notify(
            new ComplaintStatusNotification($complaint, $pesan)
        );

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui dan notifikasi dikirim!');
    }
}

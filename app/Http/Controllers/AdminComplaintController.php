<?php

namespace App\Http\Controllers;

use App\Models\Complaint;

class AdminComplaintController extends Controller
{
    // Menampilkan seluruh pengaduan mahasiswa
    public function index()
    {
        $complaints = Complaint::with([
            'user',
            'category'
        ])
        ->latest()
        ->get();

        return view('admin.pengaduan.index', compact('complaints'));
    }
}

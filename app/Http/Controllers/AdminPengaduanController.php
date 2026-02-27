<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class AdminPengaduanController extends Controller
{
    // Halaman daftar pengaduan untuk admin
    public function index(Request $request)
    {
        $query = Pengaduan::with('user');

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Search judul
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Urutkan terbaru
        $data = $query->orderBy('created_at', 'desc')->get();

        return view('admin.pengaduan.index', compact('data'));
    }

    // Detail pengaduan
    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }
}
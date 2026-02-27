<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class SiswaPengaduanController extends Controller
{
    // Halaman daftar pengaduan siswa
    public function index(Request $request)
    {
        $query = Pengaduan::where('user_id', session('user_id'));

        // Filter berdasarkan status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan judul
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Urutkan terbaru
        $data = $query->orderBy('created_at', 'desc')->get();

        return view('siswa.pengaduan.index', compact('data'));
    }

    // Halaman form buat pengaduan baru
    public function create()
    {
        return view('siswa.pengaduan.create');
    }

    // Simpan pengaduan baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'lokasi' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoName = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fotoName);
        }

        Pengaduan::create([
            'user_id' => session('user_id'),
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName,
            'status' => 'menunggu'
        ]);

        return redirect('/siswa/pengaduan')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }

    // Detail pengaduan
    public function show($id)
    {
        $pengaduan = Pengaduan::where('user_id', session('user_id'))
            ->where('id', $id)
            ->firstOrFail();

        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    // Hapus pengaduan
    public function delete($id)
    {
        $pengaduan = Pengaduan::where('user_id', session('user_id'))
            ->where('id', $id)
            ->firstOrFail();

        // Hapus file foto jika ada
        if ($pengaduan->foto && file_exists(public_path('uploads/' . $pengaduan->foto))) {
            unlink(public_path('uploads/' . $pengaduan->foto));
        }

        $pengaduan->delete();

        return redirect('/siswa/pengaduan')
            ->with('success', 'Pengaduan berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // 1. TAMPILKAN SEMUA GAMBAR (Halaman Admin)
    public function index()
    {
        $galleries = Gallery::latest()->get(); // Ambil data terbaru
        return view('admin.galleries.index', compact('galleries'));
    }

    // 2. SIMPAN GAMBAR BARU (Proses Upload)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Maksimal 2MB
        ]);

        // Proses Upload File
        if ($request->hasFile('image')) {
            // Simpan gambar ke folder 'public/galleries'
            $imagePath = $request->file('image')->store('galleries', 'public');

            // Simpan info ke database
            Gallery::create([
                'title' => $request->title,
                'image_path' => $imagePath,
            ]);

            return back()->with('success', 'Gambar berhasil ditambahkan!');
        }

        return back()->with('error', 'Gagal mengupload gambar.');
    }

    // 3. HAPUS GAMBAR
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        // Hapus file fisik dari folder storage
        if (Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        // Hapus data dari database
        $gallery->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}

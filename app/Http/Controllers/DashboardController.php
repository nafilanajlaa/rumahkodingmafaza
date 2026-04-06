<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Program;
use App\Models\Registration; // <--- Import ini
use Carbon\Carbon;           // <--- Import ini untuk urusan tanggal
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Kelas Aktif
        $activeProgramsCount = Program::where('is_active', true)->count();

        // 2. Hitung Galeri
        $galleriesCount = Gallery::count();

        // 3. Hitung Total Pendaftar (Semua status)
        $registrantsCount = Registration::count();

        // 4. Hitung Pendaftar Baru (7 Hari Terakhir)
        $newRegistrantsCount = Registration::where('created_at', '>=', Carbon::now()->subDays(7))->count();

        // 5. Ambil 5 Pendaftar Terbaru untuk Tabel
        $latestRegistrations = Registration::with('program')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'activeProgramsCount',
            'galleriesCount',
            'registrantsCount',
            'newRegistrantsCount',
            'latestRegistrations'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // Ambil data profil pertama (id = 1)
        // first() otomatis mengambil baris pertama, jika kosong dia null
        $profile = Profile::first();

        return view('admin.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'vision'      => 'required|string',
            'mission'     => 'required|string', // Boleh berisi HTML (ul/li)
        ]);

        // Update data id=1. Jika belum ada, create baru (updateOrCreate).
        $profile = Profile::updateOrCreate(
            ['id' => 1], // Kunci pencarian
            [
                'description' => $request->description,
                'vision'      => $request->vision,
                'mission'     => $request->mission
            ]
        );

        return back()->with('success', 'Profil lembaga berhasil diperbarui!');
    }
}

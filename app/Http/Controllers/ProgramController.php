<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    // 1. TAMPILKAN DAFTAR KELAS
    public function index()
    {
        $programs = Program::all();
        return view('admin.programs.index', compact('programs'));
    }

    // 2. FORM TAMBAH KELAS
    public function create()
    {
        return view('admin.programs.create');
    }

    // 3. SIMPAN KELAS BARU
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'age_group'   => 'required|string|max:50',
            'description' => 'required|string',
            // VALIDASI BARU SESUAI DIAGRAM
            'price'       => 'required|string',
            'day'         => 'required|string',
            'time_start'  => 'required',
            'time_end'    => 'required',
            'teacher'     => 'required|string',
            // UI
            'color_theme' => 'required|in:emerald,sky,violet,pink,orange', // Validasi pilihan warna
        ]);

        Program::create([
            'title'       => $request->title,
            'age_group'   => $request->age_group,
            'description' => $request->description,
            // SIMPAN DATA BARU
            'price'       => $request->price,
            'day'         => $request->day,
            'time_start'  => $request->time_start,
            'time_end'    => $request->time_end,
            'teacher'     => $request->teacher,
            // UI
            'color_theme' => $request->color_theme,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('programs.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    // 4. FORM EDIT KELAS
    public function edit($id)
    {
        $program = Program::findOrFail($id);
        return view('admin.programs.edit', compact('program'));
    }

    // 5. UPDATE DATA KELAS
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'age_group'   => 'required|string|max:50',
            'description' => 'required|string',
            'price'       => 'required|string',
            'day'         => 'required|string',
            'time_start'  => 'required',
            'time_end'    => 'required',
            'teacher'     => 'required|string',
            'color_theme' => 'required|in:emerald,sky,violet,pink,orange',
        ]);

        $program = Program::findOrFail($id);

        $program->update([
            'title'       => $request->title,
            'age_group'   => $request->age_group,
            'description' => $request->description,
            'price'       => $request->price,
            'day'         => $request->day,
            'time_start'  => $request->time_start,
            'time_end'    => $request->time_end,
            'teacher'     => $request->teacher,
            'color_theme' => $request->color_theme,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('programs.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    // 6. HAPUS KELAS
    public function destroy($id)
    {
        $program = Program::findOrFail($id);
        $program->delete();

        return back()->with('success', 'Kelas berhasil dihapus.');
    }
}

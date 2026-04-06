<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationSuccessMail;
use App\Mail\RegistrationStatusUpdateMail;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    // ================= ADMIN =================

    public function index(Request $request)
    {
        $query = Registration::with('program')->latest();

        // Logika Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                    ->orWhere('registration_code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->get();

        return view('admin.registrations.index', compact('registrations'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected,pending',
            'rejection_note' => 'nullable|string'
        ]);

        $registration = Registration::findOrFail($id);

        $oldStatus = $registration->status;

        $registration->update([
            'status' => $request->status,
            'rejection_note' => $request->status == 'rejected' ? $request->rejection_note : null,
        ]);

        if ($oldStatus != $request->status && $request->status != 'pending') {
            try {
                Mail::to($registration->email)->send(new RegistrationStatusUpdateMail($registration));
            } catch (\Exception $e) {
                Log::error('Gagal kirim email: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Status pendaftaran diperbarui!');
    }

    // ================= PUBLIC =================

    public function create()
    {
        $programs = Program::where('is_active', true)->get();
        return view('register', compact('programs'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input (+ Validasi File Gambar)
        $request->validate([
            'program_id'    => 'required|exists:programs,id',
            'student_name'  => 'required|string|max:255',
            'age'           => 'required|integer|min:6|max:12',
            'parent_name'   => 'required|string|max:255',
            'email'         => 'required|email',
            'whatsapp'      => 'required|numeric',
            'note'          => 'nullable|string',
            // Validasi Gambar: Wajib, Harus Gambar (jpg,png), Max 2MB
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Upload Gambar
        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            // Simpan ke folder 'storage/app/public/payments'
            $proofPath = $request->file('payment_proof')->store('payments', 'public');
        }

        // 3. Simpan ke Database
        $registration = Registration::create([
            'program_id'    => $request->program_id,
            'student_name'  => $request->student_name,
            'age'           => $request->age,
            'parent_name'   => $request->parent_name,
            'email'         => $request->email,
            'whatsapp'      => $request->whatsapp,
            'note'          => $request->note,
            'payment_proof' => $proofPath, // Simpan path gambar
            'status'        => 'pending'
        ]);

        try {
            Mail::to($registration->email)->send(new RegistrationSuccessMail($registration));
        } catch (\Exception $e) {
            Log::error('Gagal kirim email: ' . $e->getMessage());
        }

        // 4. Redirect dengan Pesan Sukses
        return redirect()->route('register')->with('success_register', [
            'code' => $registration->registration_code,
            'name' => $registration->student_name,
            'email' => $registration->email
        ]);
    }

    // API untuk Cek Status via AJAX
    public function checkStatus(Request $request)
    {
        $code = $request->query('code');

        $registration = Registration::with('program')
            ->where('registration_code', $code)
            ->first();

        if ($registration) {
            return response()->json([
                'status' => 'found',
                'data' => [
                    'name' => $registration->student_name,
                    'program' => $registration->program->title ?? 'Program Dihapus',
                    'status' => $registration->status, // pending, accepted, rejected
                    'note' => $registration->rejection_note // alasan jika ditolak
                ]
            ]);
        } else {
            return response()->json(['status' => 'not_found']);
        }
    }
}

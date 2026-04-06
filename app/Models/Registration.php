<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Registration extends Model
{
    protected $fillable = [
        'registration_code',
        'program_id',
        'student_name',
        'age',
        'parent_name',
        'email',
        'whatsapp',
        'note',
        'payment_proof',
        'status',
        'rejection_note'
    ];

    // Relasi: Satu pendaftaran milik satu program
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    // --- MAGIC FUNCTION ---
    // Fungsi ini jalan otomatis SAAT data akan dibuat (Creating)
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Generate kode unik: RKM- + 5 Huruf/Angka Acak Kapital
            // Contoh hasil: RKM-X7Y2A
            $model->registration_code = 'RKM-' . strtoupper(Str::random(5));
        });
    }
}

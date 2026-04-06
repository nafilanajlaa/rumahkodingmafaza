<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'title',
        'age_group',
        'description',
        'price',
        'day',
        'time_start',
        'time_end',
        'teacher',
        'color_theme',
        'is_active',
    ];

    // Mengubah tipe data integer (1/0) di database menjadi boolean (true/false) di PHP
    protected $casts = [
        'is_active' => 'boolean',
    ];
}

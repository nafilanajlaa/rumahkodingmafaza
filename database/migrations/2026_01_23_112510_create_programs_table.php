<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id(); // Ini sama dengan id_program
            $table->string('title');       // nama_program
            $table->string('age_group');   // level_usia
            $table->text('description');   // deskripsi
            $table->string('price');       // harga (String biar bisa tulis "Rp 300rb/bln")
            $table->string('day');         // hari (Senin, Selasa, dst)
            $table->time('time_start');    // jam_mulai
            $table->time('time_end');      // jam_selesai
            $table->string('teacher');     // pengajar
            // ---------------------------------

            // Fitur tambahan
            $table->string('color_theme')->default('emerald');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};

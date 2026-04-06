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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            // Kode unik (misal: RKM-X82A), wajib unique biar gak ada yang kembar
            $table->string('registration_code')->unique();

            // Relasi ke tabel programs
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');

            $table->string('student_name');
            $table->integer('age');
            $table->string('parent_name');
            $table->string('email'); // Wajib
            $table->string('whatsapp');

            $table->text('note')->nullable(); // Catatan dari Ortu

            $table->string('payment_proof');

            // Status: pending, accepted (diterima), rejected (ditolak)
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');

            $table->text('rejection_note')->nullable(); // Alasan Penolakan dari Admin

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};

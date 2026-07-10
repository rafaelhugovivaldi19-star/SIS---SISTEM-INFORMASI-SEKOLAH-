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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel siswa dan guru (Foreign Key)
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
            
            // Kolom Nilai Akademik
            $table->integer('assignment_score'); // Nilai Tugas
            $table->integer('uts_score');        // Nilai UTS
            $table->integer('uas_score');        // Nilai UAS
            $table->string('grade_letter');      // Predikat Huruf (A, B, C, D)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
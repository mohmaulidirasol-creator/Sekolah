<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nilai_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade');
            $table->string('mata_pelajaran');
            $table->decimal('nilai', 5, 2);
            $table->enum('semester', ['1', '2']);
            $table->year('tahun_ajaran');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('nilai_siswas'); }
};
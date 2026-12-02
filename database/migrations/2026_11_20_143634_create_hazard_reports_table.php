<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hazard_reports', function (Blueprint $table) {
            $table->id();
            $table->string('reporter_name');
            $table->string('location_name'); // Contoh: Simpang Lima Madiun / Jl. Pahlawan
            $table->enum('category', ['kemacetan', 'genangan_air', 'jalan_rusak', 'kecelakaan']);
            $table->text('description');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 11, 7);
            $table->string('photo_path')->nullable();
            $table->enum('status', ['pending', 'verified', 'resolved'])->default('pending');
            $table->integer('risk_score')->default(0); // Skor hasil Sistem Cerdas
            $table->enum('zone_level', ['hijau', 'kuning', 'merah'])->default('hijau');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hazard_reports');
    }
};
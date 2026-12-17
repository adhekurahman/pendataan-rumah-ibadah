<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rumah_ibadah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('pengurus_id')->constrained('users')->onDelete('cascade');
            $table->string('jenis_ibadah', 50);
            $table->string('nama_rumah_ibadah');
            $table->string('provinsi', 100);
            $table->string('kota', 100);
            $table->text('alamat');
            $table->integer('kapasitas');
            $table->string('status', 30)->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rumah_ibadah');
    }
};

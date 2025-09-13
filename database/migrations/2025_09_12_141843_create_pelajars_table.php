<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelajars', function (Blueprint $table) {
            $table->id();
            $table->char('nim', 8)->unique();
            $table->string('nama');
            $table->date('tanggal_lahir');
            $table->decimal('nilai', 5, 2)->default((100));
            $table->string('tempat_lahir');
            $table->string('kelas');
            $table->string('jurusan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelajars');
    }
};

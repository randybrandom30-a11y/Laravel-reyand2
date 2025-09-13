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
        Schema::table('pelajars', function (Blueprint $table) {
            $table->renameColumn('nama','nama_lengkap');
            $table->text('alamat')->after('tanggal_lahir');
            $table->dropColumn('nilai');   //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pelajars', function (Blueprint $table) {
            $table->renameColumn('nama_lengkap','nama');
            $table->dropColumn('alamat');
            $table->decimal('ipk',3,2)->default(100);//
        });
    }
};

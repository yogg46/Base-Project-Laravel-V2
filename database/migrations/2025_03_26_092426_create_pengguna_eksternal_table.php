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
        Schema::create('pengguna_eksternal_afs', function (Blueprint $table) {
            // $table->id();
            $table->foreignuuid('id')->primary()->references('id')->on('users')->onUpdate('CASCADE')->onDelete('RESTRICT');
            $table->string('nik');
            $table->text('nama');
            $table->text('alamat');
            $table->string('notelp');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna_eksternal_afs');
    }
};

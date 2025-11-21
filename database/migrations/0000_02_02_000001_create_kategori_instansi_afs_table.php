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
        Schema::create('kategori_instansi_afs', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->integer('urutan');
            $table->string('kategori');
            $table->string('publish', 1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_instansi_afs');
    }
};

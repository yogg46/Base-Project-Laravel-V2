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
        Schema::create('instansi_afs', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('instansi');
            $table->text('link')->nullable();
            $table->foreignuuid('fk_id_kategori')->references('id')->on('kategori_instansi_afs')->onUpdate('CASCADE')->onDelete('RESTRICT');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instansi_afs');
    }
};

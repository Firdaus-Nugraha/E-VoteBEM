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
        Schema::create('kandidat', function (Blueprint $table) {
            $table->increments('id_kandidat');
            $table->string('nama_ketua', 100);
            $table->string('nama_wakil', 100);
            $table->text('visi');
            $table->text('misi');
            $table->string('foto', 255);
            $table->integer('nomor_urut')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kandidat');
    }
};

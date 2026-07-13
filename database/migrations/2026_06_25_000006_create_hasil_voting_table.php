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
        Schema::create('hasil_voting', function (Blueprint $table) {
            $table->increments('id_hasil');
            $table->unsignedInteger('id_kandidat');
            $table->unsignedInteger('id_jadwal');
            $table->integer('jumlah_suara')->default(0);
            $table->float('persentase')->default(0.0);
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('id_kandidat')->references('id_kandidat')->on('kandidat')->onDelete('cascade');
            $table->foreign('id_jadwal')->references('id_jadwal')->on('jadwal_voting')->onDelete('cascade');
            
            // Unique constraint to ensure one record per candidate per schedule
            $table->unique(['id_kandidat', 'id_jadwal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_voting');
    }
};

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
    Schema::create('makanans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_makanan');
        $table->string('nama_tempat');
        $table->unsignedInteger('jumlah');
        $table->unsignedInteger('harga')->default(0);
        $table->dateTime('batas_waktu');
        $table->string('status')->default('tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('makanans');
    }
};

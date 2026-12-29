<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('makanans', function (Blueprint $table) {
            if (!Schema::hasColumn('makanans', 'link_maps')) {
                $table->string('link_maps')->nullable();
            }
            if (!Schema::hasColumn('makanans', 'nomor_wa')) {
                $table->string('nomor_wa')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('makanans', function (Blueprint $table) {
            $table->dropColumn(['link_maps', 'nomor_wa']);
        });
    }
};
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
        Schema::create('esemenyek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kat_id');
            $table->String('esemeny_nev');
            $table->String('leiras');
            $table->Integer('ar');
            $table->Integer('resztvevok');
            $table->String('kep_Url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esemenyek');
    }
};

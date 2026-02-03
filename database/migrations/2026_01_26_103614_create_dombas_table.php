<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dombas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_domba');
            $table->string('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable();
            $table->string('induk')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dombas');
    }
};
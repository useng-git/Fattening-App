<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekam_bobots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('domba_id')->constrained()->onDelete('cascade');
            $table->decimal('bobot', 6, 2);
            $table->date('tanggal_ukur');
            $table->text('kondisi_kesehatan')->nullable();
            $table->string('pemberian_pakan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekam_bobots');
    }
};
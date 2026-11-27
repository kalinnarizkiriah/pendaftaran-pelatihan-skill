<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_mingguans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftarans')->cascadeOnDelete();
            $table->unsignedTinyInteger('minggu_ke');
            $table->decimal('nilai_mingguan', 5, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'minggu_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_mingguans');
    }
};
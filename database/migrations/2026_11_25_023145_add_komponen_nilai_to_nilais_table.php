<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->decimal('nilai_mingguan', 5, 2)->nullable()->after('pendaftaran_id');
            $table->decimal('nilai_sikap', 5, 2)->nullable()->after('nilai_mingguan');
            $table->decimal('nilai_tugas', 5, 2)->nullable()->after('nilai_sikap');
            $table->decimal('nilai_akhir', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropColumn(['nilai_mingguan', 'nilai_sikap', 'nilai_tugas']);
            $table->integer('nilai_akhir')->nullable()->change();
        });
    }
};
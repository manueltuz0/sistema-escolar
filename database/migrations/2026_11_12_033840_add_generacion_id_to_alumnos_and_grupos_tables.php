<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->foreignId('generacion_id')
                ->nullable()
                ->after('grupo_id')
                ->constrained('generaciones')
                ->restrictOnDelete();
        });

        Schema::table('grupos', function (Blueprint $table) {
            $table->foreignId('generacion_id')
                ->nullable()
                ->after('ciclo_escolar_id')
                ->constrained('generaciones')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('grupos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('generacion_id');
        });

        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('generacion_id');
        });
    }
};

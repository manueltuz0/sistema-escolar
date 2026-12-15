<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materias_recuperacion', function (Blueprint $table) {
            $table->decimal('calificacion_original', 5, 2)
                ->nullable()
                ->after('asignacion_materia_id');
        });
    }

    public function down(): void
    {
        Schema::table('materias_recuperacion', function (Blueprint $table) {
            $table->dropColumn('calificacion_original');
        });
    }
};

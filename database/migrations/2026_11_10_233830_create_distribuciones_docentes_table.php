<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribuciones_docentes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('docente_id')
                ->constrained('docentes')
                ->restrictOnDelete();

            $table->foreignId('materia_id')
                ->constrained('materias')
                ->restrictOnDelete();

            $table->char('grupo_letra', 1);

            $table->timestamps();

            $table->unique(
                ['docente_id', 'materia_id', 'grupo_letra'],
                'distribucion_docente_unica'
            );

            $table->index('materia_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribuciones_docentes');
    }
};

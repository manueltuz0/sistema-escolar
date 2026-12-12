<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribuciones_carga', function (Blueprint $table) {
            $table->id();

            $table->foreignId('carga_academica_materia_id')
                ->constrained('cargas_academicas_materias')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('asignacion_materia_id')
                ->constrained('asignaciones_materias')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('horas_semanales');

            $table->timestamps();

            $table->unique(
                ['carga_academica_materia_id', 'asignacion_materia_id'],
                'distribucion_carga_unica'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribuciones_carga');
    }
};
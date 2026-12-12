<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargas_academicas_materias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('carga_academica_id')
                ->constrained('cargas_academicas')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('materia_id')
                ->constrained('materias')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('horas_oficiales');

            $table->timestamps();

            $table->unique(
                ['carga_academica_id', 'materia_id'],
                'carga_materia_unica'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargas_academicas_materias');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargas_academicas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('docente_id')
                ->constrained('docentes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('ciclo_escolar_id')
                ->constrained('ciclos_escolares')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('total_horas_oficiales');

            $table->timestamps();

            $table->unique(
                ['docente_id', 'ciclo_escolar_id'],
                'carga_docente_periodo_unica'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargas_academicas');
    }
};
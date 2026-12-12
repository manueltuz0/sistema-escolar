<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_grupos', function (Blueprint $table) {
            $table->id();

            // Alumno al que pertenece el movimiento
            $table->foreignId('alumno_id')
                ->constrained('alumnos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Grupo anterior y grupo nuevo
            $table->foreignId('grupo_anterior_id')
                ->nullable()
                ->constrained('grupos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('grupo_nuevo_id')
                ->nullable()
                ->constrained('grupos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Periodo escolar anterior y nuevo
            $table->foreignId('periodo_anterior_id')
                ->nullable()
                ->constrained('ciclos_escolares')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('periodo_nuevo_id')
                ->nullable()
                ->constrained('ciclos_escolares')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // ingreso, avanza, repite, cambio_manual o egreso
            $table->string('tipo_movimiento', 30);

            // Usuario que realizó o autorizó el movimiento
            $table->foreignId('usuario_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->text('observaciones')->nullable();

            $table->timestamp('fecha_movimiento')->useCurrent();

            $table->timestamps();

            $table->index(['alumno_id', 'fecha_movimiento']);
            $table->index('tipo_movimiento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_grupos');
    }
};

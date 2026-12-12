<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('alumno_id')
                ->constrained('alumnos')
                ->restrictOnDelete();

            $table->foreignId('grupo_id')
                ->constrained('grupos')
                ->restrictOnDelete();

            $table->foreignId('ciclo_escolar_id')
                ->constrained('ciclos_escolares')
                ->restrictOnDelete();

            $table->string('estado', 30)->default('Inscrito');

            $table->timestamps();

            // Un alumno solamente puede tener una inscripción
            // por cada periodo escolar.
            $table->unique(
                ['alumno_id', 'ciclo_escolar_id'],
                'inscripciones_alumno_periodo_unique'
            );
        });

        // Copiar las inscripciones actuales de los alumnos.
        // El grupo determina el periodo al que pertenecen actualmente.
        DB::table('inscripciones')->insertUsing(
            [
                'alumno_id',
                'grupo_id',
                'ciclo_escolar_id',
                'estado',
                'created_at',
                'updated_at'
            ],
            DB::table('alumnos as a')
                ->join('grupos as g', 'g.id', '=', 'a.grupo_id')
                ->select(
                    'a.id',
                    'g.id',
                    'g.ciclo_escolar_id',
                    DB::raw("'Inscrito'"),
                    DB::raw('CURRENT_TIMESTAMP'),
                    DB::raw('CURRENT_TIMESTAMP')
                )
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('propuestas_horarios_detalles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('propuesta_horario_id')
                ->constrained('propuestas_horarios')
                ->cascadeOnDelete();

            $table->foreignId('asignacion_materia_id')
                ->constrained('asignaciones_materias')
                ->restrictOnDelete();

            $table->string('dia', 15);
            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->timestamps();

            $table->index(['dia', 'hora_inicio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('propuestas_horarios_detalles');
    }
};

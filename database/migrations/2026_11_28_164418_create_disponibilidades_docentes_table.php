
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disponibilidades_docentes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('docente_id')
                ->constrained('docentes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('ciclo_escolar_id')
                ->constrained('ciclos_escolares')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('dia', 15);

            $table->time('hora_inicio');

            $table->time('hora_fin');

            $table->timestamps();

            $table->index(
                ['docente_id', 'ciclo_escolar_id', 'dia'],
                'disponibilidad_docente_periodo_dia'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disponibilidades_docentes');
    }
};

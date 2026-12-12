
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Primero crear un índice independiente para docente_id.
        // Así la clave foránea ya no dependerá del índice anterior.
        Schema::table('asignaciones_materias', function (Blueprint $table) {
            $table->index(
                'docente_id',
                'asig_mat_docente_idx'
            );
        });

        // Ahora sí podemos sustituir la restricción anterior.
        Schema::table('asignaciones_materias', function (Blueprint $table) {

            $table->dropUnique('asig_mat_unica');

            $table->unique(
                [
                    'materia_id',
                    'grupo_id',
                    'ciclo_escolar_id'
                ],
                'asig_mat_materia_grupo_periodo_unico'
            );
        });
    }

    public function down(): void
    {
        // Restaurar primero la restricción anterior.
        Schema::table('asignaciones_materias', function (Blueprint $table) {

            $table->dropUnique(
                'asig_mat_materia_grupo_periodo_unico'
            );

            $table->unique(
                [
                    'docente_id',
                    'materia_id',
                    'grupo_id',
                    'ciclo_escolar_id'
                ],
                'asig_mat_unica'
            );
        });

        // Después eliminar el índice independiente.
        Schema::table('asignaciones_materias', function (Blueprint $table) {
            $table->dropIndex('asig_mat_docente_idx');
        });
    }
};

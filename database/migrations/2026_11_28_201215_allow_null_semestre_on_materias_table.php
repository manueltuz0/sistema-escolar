
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->unsignedTinyInteger('semestre')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        // Antes de revertir esta migración, todas las materias
        // deben tener un semestre asignado.
        Schema::table('materias', function (Blueprint $table) {
            $table->unsignedTinyInteger('semestre')
                ->nullable(false)
                ->change();
        });
    }
};

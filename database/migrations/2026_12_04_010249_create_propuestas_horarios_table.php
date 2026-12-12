
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('propuestas_horarios', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ciclo_escolar_id')
                ->constrained('ciclos_escolares')
                ->restrictOnDelete();

            $table->string('nombre', 100);
            $table->string('estado', 30)->default('pendiente');

            $table->unsignedInteger('total_bloques')->default(0);
            $table->unsignedInteger('bloques_asignados')->default(0);

            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->index(['ciclo_escolar_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('propuestas_horarios');
    }
};

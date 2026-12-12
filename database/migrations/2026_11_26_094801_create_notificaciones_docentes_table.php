<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones_docentes', function (Blueprint $table) {
            $table->id();

            // Evento relacionado; puede ser nulo para avisos generales.
            $table->foreignId('evento_id')
                ->nullable()
                ->constrained('eventos')
                ->nullOnDelete();

            // Usuario que realizó el envío.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('tipo', 20); // evento o general
            $table->string('asunto');
            $table->longText('mensaje');

            // Estado general del envío.
            $table->string('estado', 20)->default('pendiente');

            $table->timestamp('enviado_en')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones_docentes');
    }
};

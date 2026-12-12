
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificacion_docente_destinatarios', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('notificacion_docente_id');
            $table->unsignedBigInteger('docente_id')->nullable();

            $table->string('nombre_docente');
            $table->string('email');

            $table->string('estado', 20)->default('pendiente');
            $table->text('error')->nullable();

            $table->timestamps();

            // Llaves foráneas con nombres cortos.
            $table->foreign('notificacion_docente_id', 'ndd_notif_fk')
                ->references('id')
                ->on('notificaciones_docentes')
                ->cascadeOnDelete();

            $table->foreign('docente_id', 'ndd_docente_fk')
                ->references('id')
                ->on('docentes')
                ->nullOnDelete();

            $table->index('email', 'ndd_email_idx');
            $table->index('estado', 'ndd_estado_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacion_docente_destinatarios');
    }
};

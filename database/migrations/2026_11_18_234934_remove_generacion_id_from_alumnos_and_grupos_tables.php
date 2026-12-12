
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('generacion_id');
        });

        Schema::table('grupos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('generacion_id');
        });

        Schema::dropIfExists('generaciones');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('generaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('anio')->unique();
            $table->string('nombre', 20)->unique();
            $table->date('fecha_ingreso')->nullable();
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });

        Schema::table('alumnos', function (Blueprint $table) {
            $table->foreignId('generacion_id')
                ->nullable()
                ->constrained('generaciones')
                ->restrictOnDelete();
        });

        Schema::table('grupos', function (Blueprint $table) {
            $table->foreignId('generacion_id')
                ->nullable()
                ->constrained('generaciones')
                ->restrictOnDelete();
        });
    }
};

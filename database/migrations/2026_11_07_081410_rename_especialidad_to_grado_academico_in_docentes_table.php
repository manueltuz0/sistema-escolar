
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->renameColumn('especialidad', 'grado_academico');
        });

        DB::table('docentes')->update([
            'grado_academico' => 'Por confirmar',
        ]);
    }

    public function down(): void
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->renameColumn('grado_academico', 'especialidad');
        });
    }
};

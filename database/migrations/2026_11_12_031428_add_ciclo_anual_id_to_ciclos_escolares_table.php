<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ciclos_escolares', function (Blueprint $table) {
            $table->foreignId('ciclo_anual_id')
                ->nullable()
                ->after('id')
                ->constrained('ciclos_anuales')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ciclos_escolares', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ciclo_anual_id');
        });
    }
};

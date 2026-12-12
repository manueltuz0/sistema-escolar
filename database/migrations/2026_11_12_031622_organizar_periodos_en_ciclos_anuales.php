<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration


{
    public function up(): void
    {
        // Verificar que los periodos existentes sean los esperados.
        $periodos = [
            2 => '26A',
            3 => '27A',
            5 => '27B',
        ];

        foreach ($periodos as $id => $nombre) {
            $existe = DB::table('ciclos_escolares')
                ->where('id', $id)
                ->where('nombre', $nombre)
                ->exists();

            if (!$existe) {
                throw new RuntimeException(
                    "No se encontró el periodo esperado: ID {$id}, nombre {$nombre}."
                );
            }
        }

        // Registrar los ciclos escolares anuales.
        DB::table('ciclos_anuales')->insert([
            [
                'nombre' => '2026-2027',
                'fecha_inicio' => '2026-08-01',
                'fecha_fin' => '2027-07-31',
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => '2027-2028',
                'fecha_inicio' => '2027-08-01',
                'fecha_fin' => '2028-07-31',
                'activo' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $ciclo2026 = DB::table('ciclos_anuales')
            ->where('nombre', '2026-2027')
            ->value('id');

        $ciclo2027 = DB::table('ciclos_anuales')
            ->where('nombre', '2027-2028')
            ->value('id');

        // Relacionar y corregir los periodos existentes.
        DB::table('ciclos_escolares')
            ->where('id', 2)
            ->update([
                'nombre' => '2026B',
                'fecha_inicio' => '2026-08-01',
                'fecha_fin' => '2027-01-31',
                'ciclo_anual_id' => $ciclo2026,
                'updated_at' => now(),
            ]);

        DB::table('ciclos_escolares')
            ->where('id', 3)
            ->update([
                'nombre' => '2027A',
                'fecha_inicio' => '2027-02-01',
                'fecha_fin' => '2027-07-31',
                'ciclo_anual_id' => $ciclo2026,
                'updated_at' => now(),
            ]);

        DB::table('ciclos_escolares')
            ->where('id', 5)
            ->update([
                'nombre' => '2027B',
                'fecha_inicio' => '2027-08-01',
                'fecha_fin' => '2028-01-31',
                'ciclo_anual_id' => $ciclo2027,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Desvincular los periodos antes de eliminar los ciclos anuales.
        DB::table('ciclos_escolares')
            ->whereIn('id', [2, 3, 5])
            ->update(['ciclo_anual_id' => null]);

        // Restaurar los datos originales.
        DB::table('ciclos_escolares')->where('id', 2)->update([
            'nombre' => '26A',
            'fecha_inicio' => '2026-08-01',
            'fecha_fin' => '2026-12-31',
        ]);

        DB::table('ciclos_escolares')->where('id', 3)->update([
            'nombre' => '27A',
            'fecha_inicio' => '2027-01-01',
            'fecha_fin' => '2027-07-31',
        ]);

        DB::table('ciclos_escolares')->where('id', 5)->update([
            'nombre' => '27B',
            'fecha_inicio' => '2027-08-01',
            'fecha_fin' => '2028-02-01',
        ]);

        DB::table('ciclos_anuales')
            ->whereIn('nombre', ['2026-2027', '2027-2028'])
            ->delete();
    }
};

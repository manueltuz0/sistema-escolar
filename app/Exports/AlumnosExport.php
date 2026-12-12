<?php

namespace App\Exports;

use App\Models\Alumno;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AlumnosExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Enumerable
    {
        return Alumno::with([
            'grupo',
            'responsables',
        ])
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();
    }

    public function headings(): array
    {
        return [
            'matricula',
            'nombres',
            'apellidos',
            'email',
            'telefono',
            'grado',
            'grupo',
            'responsable_nombre',
            'responsable_parentesco',
            'responsable_telefono',
        ];
    }

    public function map($alumno): array
    {
        $responsable = $alumno->responsables
            ->firstWhere('es_principal', true)
            ?? $alumno->responsables->first();

        return [
            $alumno->matricula,
            $alumno->nombres,
            $alumno->apellidos,
            $alumno->email,
            $alumno->telefono ?? '',
            $alumno->grupo->grado ?? '',
            $alumno->grupo->nombre ?? '',
            $responsable->nombre ?? '',
            $responsable->parentesco ?? '',
            $responsable->telefono ?? '',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MateriaRecuperacion extends Model
{
    use HasFactory;

    protected $table = 'materias_recuperacion';

    protected $fillable = [
    'inscripcion_recuperacion_id',
    'asignacion_materia_id',
    'calificacion_original',
    'fecha_recuperacion',
    'calificacion_recuperacion',
    'fecha_ordinario',
    'calificacion_ordinario',
    'estado',
];

   protected $casts = [
    'calificacion_original' => 'decimal:2',
    'fecha_recuperacion' => 'date',
    'fecha_ordinario' => 'date',
    'calificacion_recuperacion' => 'decimal:2',
    'calificacion_ordinario' => 'decimal:2',
];
    public function inscripcion()
    {
        return $this->belongsTo(
            InscripcionRecuperacion::class,
            'inscripcion_recuperacion_id'
        );
    }

    public function asignacionMateria()
    {
        return $this->belongsTo(
            AsignacionMateria::class,
            'asignacion_materia_id'
        );
    }
}

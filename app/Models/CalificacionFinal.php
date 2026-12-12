<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalificacionFinal extends Model
{
    protected $table = 'calificaciones_finales';

    protected $fillable = [
        'alumno_id',
        'asignacion_materia_id',
        'calificacion',
    ];

    protected $casts = [
        'calificacion' => 'decimal:2',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }

    public function asignacionMateria()
    {
        return $this->belongsTo(
            AsignacionMateria::class,
            'asignacion_materia_id'
        );
    }
}
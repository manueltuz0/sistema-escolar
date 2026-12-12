<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistribucionCarga extends Model
{
    protected $table = 'distribuciones_carga';

    protected $fillable = [
        'carga_academica_materia_id',
        'asignacion_materia_id',
        'horas_semanales',
    ];

    public function cargaAcademicaMateria(): BelongsTo
    {
        return $this->belongsTo(
            CargaAcademicaMateria::class,
            'carga_academica_materia_id'
        );
    }

    public function asignacionMateria(): BelongsTo
    {
        return $this->belongsTo(
            AsignacionMateria::class,
            'asignacion_materia_id'
        );
    }
}

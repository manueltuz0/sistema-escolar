<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CargaAcademicaMateria extends Model
{
    protected $table = 'cargas_academicas_materias';

    protected $fillable = [
        'carga_academica_id',
        'materia_id',
        'horas_oficiales',
    ];

    public function cargaAcademica(): BelongsTo
    {
        return $this->belongsTo(
            CargaAcademica::class,
            'carga_academica_id'
        );
    }

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class);
    }

    public function distribuciones(): HasMany
    {
        return $this->hasMany(
            DistribucionCarga::class,
            'carga_academica_materia_id'
        );
    }
}

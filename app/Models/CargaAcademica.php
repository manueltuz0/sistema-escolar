<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CargaAcademica extends Model
{
    protected $table = 'cargas_academicas';

    protected $fillable = [
        'docente_id',
        'ciclo_escolar_id',
        'total_horas_oficiales',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }

    public function cicloEscolar(): BelongsTo
    {
        return $this->belongsTo(CicloEscolar::class);
    }

    public function materias(): HasMany
    {
        return $this->hasMany(
            CargaAcademicaMateria::class,
            'carga_academica_id'
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';

   protected $fillable = [
    'clave',
    'nombre',
    'descripcion',
    'semestre',
    'horas_semana',
    'activa',
];

   protected $casts = [
    'semestre' => 'integer',
    'horas_semana' => 'integer',
    'activa' => 'boolean',
];

    /**
     * Asignaciones de esta materia a docentes y grupos.
     */
    public function asignaciones(): HasMany
    {
        return $this->hasMany(
            AsignacionMateria::class,
            'materia_id'
        );
    }

    /**
     * Cargas académicas oficiales de esta materia.
     */
    public function cargasAcademicas(): HasMany
    {
        return $this->hasMany(
            CargaAcademicaMateria::class,
            'materia_id'
        );
    }

    public function materiasRecuperacion()
{
    return $this->hasMany(
        MateriaRecuperacion::class,
        'materia_id'
    );
}
}

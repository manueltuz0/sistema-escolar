<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CicloEscolar extends Model
{
    use HasFactory;

    protected $table = 'ciclos_escolares';

    protected $fillable = [
    'ciclo_anual_id',
    'nombre',
    'fecha_inicio',
    'fecha_fin',
    'activo',
    'semestres',
];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
        'semestres' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | ASIGNACIONES DE MATERIAS
    |--------------------------------------------------------------------------
    */

    public function asignacionesMaterias()
    {
        return $this->hasMany(
            AsignacionMateria::class,
            'ciclo_escolar_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVIDADES GRUPALES DE TUTORÍA
    |--------------------------------------------------------------------------
    */

    public function actividadesTutorias()
    {
        return $this->hasMany(
            ActividadTutoria::class,
            'ciclo_escolar_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GRUPOS
    |--------------------------------------------------------------------------
    */

    public function grupos()
    {
        return $this->hasMany(
            Grupo::class,
            'ciclo_escolar_id'
        );
    }


public function movimientosAnteriores()
{
    return $this->hasMany(HistorialGrupo::class, 'periodo_anterior_id');
}

public function movimientosNuevos()
{
    return $this->hasMany(HistorialGrupo::class, 'periodo_nuevo_id');
}
public function cicloAnual()
{
    return $this->belongsTo(CicloAnual::class, 'ciclo_anual_id');
}
    /*CARGAS ACADÉMICAS*/
    public function cargasAcademicas()
    {
        return $this->hasMany(
            CargaAcademica::class,
            'ciclo_escolar_id'
        );
    }
    /*DISPONIBILIDADES DOCENTES*/
    public function disponibilidadesDocentes()
    {
        return $this->hasMany(
            DisponibilidadDocente::class,
            'ciclo_escolar_id'
        );
    }

    public function inscripcionesRecuperacion()
{
    return $this->hasMany(
        InscripcionRecuperacion::class,
        'ciclo_escolar_id'
    );
}
}
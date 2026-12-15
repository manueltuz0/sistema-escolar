<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
    'matricula',
    'nombres',
    'apellidos',
    'email',
    'telefono',
    'grupo_id',
    'estado',
];

    /*
    |--------------------------------------------------------------------------
    | GRUPO
    |--------------------------------------------------------------------------
    */

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    /*
    |--------------------------------------------------------------------------
    | INCIDENCIAS
    |--------------------------------------------------------------------------
    */

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class);
    }

    /*
    |--------------------------------------------------------------------------
    | TUTORÍAS INDIVIDUALES
    |--------------------------------------------------------------------------
    */

    public function tutorias()
    {
        return $this->hasMany(Tutoria::class, 'alumno_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVIDADES GRUPALES DE TUTORÍA
    |--------------------------------------------------------------------------
    */

    public function actividadesTutorias()
    {
        return $this->belongsToMany(
            ActividadTutoria::class,
            'actividad_tutoria_alumno',
            'alumno_id',
            'actividad_tutoria_id'
        )->withPivot('asistencia', 'observaciones')
         ->withTimestamps();
    }


    public function historialGrupos()
{
    return $this->hasMany(HistorialGrupo::class)
        ->orderBy('fecha_movimiento', 'desc');
}

public function inscripciones()
{
    return $this->hasMany(Inscripcion::class, 'alumno_id');
}

public function inscripcionActual()
{
    return $this->hasOne(Inscripcion::class, 'alumno_id')
        ->latestOfMany();
}
    /*
    |--------------------------------------------------------------------------
    | RESPONSABLES DEL ALUMNO
    |--------------------------------------------------------------------------
    */

    public function responsables()
    {
        return $this->hasMany(ResponsableAlumno::class, 'alumno_id');
    }
    /*
|--------------------------------------------------------------------------
| CALIFICACIONES PARCIALES
|--------------------------------------------------------------------------
*/

public function calificaciones()
{
    return $this->hasMany(Calificacion::class, 'alumno_id');
}

/*
|--------------------------------------------------------------------------
| CALIFICACIONES FINALES
|--------------------------------------------------------------------------
*/

public function calificacionesFinales()
{
    return $this->hasMany(CalificacionFinal::class, 'alumno_id');
}

public function inscripcionesRecuperacion()
{
    return $this->hasMany(
        InscripcionRecuperacion::class,
        'alumno_id'
    );
}

}

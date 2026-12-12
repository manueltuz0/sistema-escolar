<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones';

    protected $fillable = [
        'alumno_id',
        'grupo_id',
        'ciclo_escolar_id',
        'estado',
    ];

    /*
    |--------------------------------------------------------------------------
    | ALUMNO
    |--------------------------------------------------------------------------
    */

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    /*
    |--------------------------------------------------------------------------
    | GRUPO
    |--------------------------------------------------------------------------
    */

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    /*
    |--------------------------------------------------------------------------
    | CICLO ESCOLAR
    |--------------------------------------------------------------------------
    */

    public function cicloEscolar()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }
}

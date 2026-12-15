<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscripcionRecuperacion extends Model
{
    use HasFactory;

    protected $table = 'inscripciones_recuperacion';

    protected $fillable = [
        'alumno_id',
        'ciclo_escolar_id',
        'user_id',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function cicloEscolar()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_escolar_id');
    }

    public function administrativo()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function materias()
    {
        return $this->hasMany(
            MateriaRecuperacion::class,
            'inscripcion_recuperacion_id'
        );
    }
}

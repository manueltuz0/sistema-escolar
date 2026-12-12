<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropuestaHorarioDetalle extends Model
{
    use HasFactory;

    protected $table = 'propuestas_horarios_detalles';

    protected $fillable = [
        'propuesta_horario_id',
        'asignacion_materia_id',
        'dia',
        'hora_inicio',
        'hora_fin',
    ];

    public function propuestaHorario(): BelongsTo
    {
        return $this->belongsTo(
            PropuestaHorario::class,
            'propuesta_horario_id'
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

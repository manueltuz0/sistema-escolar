<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropuestaHorario extends Model
{
    use HasFactory;

    protected $table = 'propuestas_horarios';

    protected $fillable = [
        'ciclo_escolar_id',
        'nombre',
        'estado',
        'total_bloques',
        'bloques_asignados',
        'observaciones',
    ];

    protected $casts = [
        'total_bloques' => 'integer',
        'bloques_asignados' => 'integer',
    ];

    public function cicloEscolar(): BelongsTo
    {
        return $this->belongsTo(
            CicloEscolar::class,
            'ciclo_escolar_id'
        );
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(
            PropuestaHorarioDetalle::class,
            'propuesta_horario_id'
        );
    }
}

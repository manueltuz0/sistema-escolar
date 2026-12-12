<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialGrupo extends Model
{
    protected $table = 'historial_grupos';

    protected $fillable = [
        'alumno_id',
        'grupo_anterior_id',
        'grupo_nuevo_id',
        'periodo_anterior_id',
        'periodo_nuevo_id',
        'tipo_movimiento',
        'usuario_id',
        'observaciones',
        'fecha_movimiento',
    ];

    protected function casts(): array
    {
        return [
            'fecha_movimiento' => 'datetime',
        ];
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    public function grupoAnterior(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'grupo_anterior_id');
    }

    public function grupoNuevo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'grupo_nuevo_id');
    }

    public function periodoAnterior(): BelongsTo
    {
        return $this->belongsTo(CicloEscolar::class, 'periodo_anterior_id');
    }

    public function periodoNuevo(): BelongsTo
    {
        return $this->belongsTo(CicloEscolar::class, 'periodo_nuevo_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}

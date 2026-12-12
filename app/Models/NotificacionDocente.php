<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificacionDocente extends Model
{
    protected $table = 'notificaciones_docentes';

    protected $fillable = [
        'evento_id',
        'user_id',
        'tipo',
        'asunto',
        'mensaje',
        'estado',
        'enviado_en',
    ];

    protected function casts(): array
    {
        return [
            'enviado_en' => 'datetime',
        ];
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destinatarios(): HasMany
    {
        return $this->hasMany(
            NotificacionDocenteDestinatario::class,
            'notificacion_docente_id'
        );
    }
}

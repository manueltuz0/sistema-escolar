<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificacionDocenteDestinatario extends Model
{
    protected $table = 'notificacion_docente_destinatarios';

    protected $fillable = [
        'notificacion_docente_id',
        'docente_id',
        'nombre_docente',
        'email',
        'estado',
        'error',
    ];

    public function notificacion(): BelongsTo
    {
        return $this->belongsTo(
            NotificacionDocente::class,
            'notificacion_docente_id'
        );
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class);
    }
}

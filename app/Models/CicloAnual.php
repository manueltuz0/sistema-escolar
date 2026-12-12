<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CicloAnual extends Model
{
    protected $table = 'ciclos_anuales';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'activo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    public function ciclosEscolares(): HasMany
    {
        return $this->hasMany(CicloEscolar::class, 'ciclo_anual_id');
    }
}
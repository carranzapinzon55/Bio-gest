<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Suscriptor extends Model
{
    protected $table = 'suscriptores';
    protected $primaryKey = 'id_suscriptor';
    public $timestamps = false;

    protected $fillable = [
        'correo',
        'estado',
        'cupon_enviado',
        'fecha_suscripcion',
    ];

    protected $casts = [
        'fecha_suscripcion' => 'datetime',
    ];

    /**
     * Filtra únicamente los suscriptores con estado Activo.
     */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', 'Activo');
    }
}

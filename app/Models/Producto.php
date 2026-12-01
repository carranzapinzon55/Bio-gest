<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;

    protected $fillable = [
        'id_categoria',
        'nombre_producto',
        'descripcion',
        'beneficios',
        'instrucciones_conservacion',
        'especies_recomendadas',
        'politica_reembolso',
        'precio',
        'stock',
        'stock_minimo',
        'imagen',
        'estado',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock'  => 'integer',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_producto', 'id_producto');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 'Activo');
    }

    /**
     * RQF10 / HU-10: alertas de productos activos con stock igual o inferior al mínimo.
     * COALESCE evita que un mínimo nulo oculte productos de la alerta.
     */
    public function scopeAlertaStock($query)
    {
        return $query->where('estado', 'Activo')
            ->whereRaw('stock <= COALESCE(stock_minimo, 10)');
    }

    /**
     * Productos activos que aún no están en alerta, pero están a 10 unidades del mínimo.
     */
    public function scopeMonitoreoPreventivo($query)
    {
        return $query->where('estado', 'Activo')
            ->whereRaw('stock > COALESCE(stock_minimo, 10)')
            ->whereRaw('stock <= COALESCE(stock_minimo, 10) + 10');
    }
}

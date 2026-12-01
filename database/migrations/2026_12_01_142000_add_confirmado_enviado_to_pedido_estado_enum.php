<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pedido')) {
            DB::statement("
                ALTER TABLE pedido
                MODIFY COLUMN estado_pedido ENUM(
                    'Pendiente',
                    'Confirmado',
                    'Procesando',
                    'Enviado',
                    'Despachado',
                    'Listo para retiro',
                    'Entregado',
                    'Completado',
                    'Cancelado'
                ) NOT NULL DEFAULT 'Pendiente'
            ");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pedido')) {
            DB::table('pedido')->where('estado_pedido', 'Confirmado')->update(['estado_pedido' => 'Procesando']);
            DB::table('pedido')->where('estado_pedido', 'Enviado')->update(['estado_pedido' => 'Despachado']);

            DB::statement("
                ALTER TABLE pedido
                MODIFY COLUMN estado_pedido ENUM(
                    'Pendiente',
                    'Procesando',
                    'Despachado',
                    'Listo para retiro',
                    'Entregado',
                    'Completado',
                    'Cancelado'
                ) NOT NULL DEFAULT 'Pendiente'
            ");
        }
    }
};

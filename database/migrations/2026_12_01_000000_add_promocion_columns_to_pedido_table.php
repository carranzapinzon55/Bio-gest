<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedido', function (Blueprint $table) {
            if (!Schema::hasColumn('pedido', 'id_promocion')) {
                $table->unsignedInteger('id_promocion')->nullable()->after('id_direccion');
            }

            if (!Schema::hasColumn('pedido', 'nombre_promocion')) {
                $table->string('nombre_promocion', 150)->nullable()->after('id_promocion');
            }

            if (!Schema::hasColumn('pedido', 'descuento')) {
                $table->decimal('descuento', 10, 2)->default(0.00)->after('subtotal');
            }
        });

        $foreignKeys = collect(Schema::getForeignKeys('pedido'))
            ->pluck('foreign_key');

        if (! $foreignKeys->contains('pedido_id_promocion_foreign')
            && Schema::hasColumn('pedido', 'id_promocion')
            && Schema::hasTable('promocion')) {
            Schema::table('pedido', function (Blueprint $table) {
                $table->foreign('id_promocion')
                    ->references('id_promocion')
                    ->on('promocion')
                    ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::table('pedido', function (Blueprint $table) {
            if (Schema::hasColumn('pedido', 'id_promocion')) {
                $table->dropForeign(['id_promocion']);
                $table->dropColumn('id_promocion');
            }

            if (Schema::hasColumn('pedido', 'nombre_promocion')) {
                $table->dropColumn('nombre_promocion');
            }

            if (Schema::hasColumn('pedido', 'descuento')) {
                $table->dropColumn('descuento');
            }
        });
    }
};

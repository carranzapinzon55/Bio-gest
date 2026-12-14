<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suscriptores', function (Blueprint $table) {
            $table->increments('id_suscriptor');
            $table->string('correo', 150)->unique();
            $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->string('cupon_enviado', 50)->nullable();
            $table->timestamp('fecha_suscripcion')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suscriptores');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Registro de intentos de acceso al login administrativo oculto.
     * Guarda fecha/hora, IP, correo intentado y si el acceso fue exitoso.
     */
    public function up(): void
    {
        Schema::create('intentos_login_admin', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('email', 150)->nullable();
            $table->string('ip', 45)->nullable();
            $table->boolean('exitoso')->default(false);
            $table->string('motivo', 50)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('created_at');
            $table->index('ip');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intentos_login_admin');
    }
};

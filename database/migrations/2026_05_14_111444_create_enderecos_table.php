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
        Schema::create('enderecos', function (Blueprint $table) {
            $table->id();

            // Relacionamento: user_id único garante que 1 usuário só tenha 1 endereço
            // constrained() cria a chave estrangeira automaticamente apontando para 'users'
            // onDelete('cascade') apaga o endereço se o usuário for deletado
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');

            // Campos para o endereço (API do Google Maps / ViaCEP)
            $table->string('cep', 9);
            $table->string('logradouro');
            $table->string('numero');
            $table->string('complemento')->nullable(); // Opcional
            $table->string('bairro');
            $table->string('cidade');
            $table->string('estado', 2);

            // Coordenadas para o mapa (essencial para o Google Maps)
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Mantemos os timestamps para controle de data de criação/edição
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enderecos');
    }
};

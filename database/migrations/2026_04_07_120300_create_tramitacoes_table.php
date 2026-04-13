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
        Schema::create('tramitacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->constrained('processos')->restrictOnDelete()->index('idx_tramitacoes_processo');
            $table->foreignId('origem_setor_id')->constrained('setores')->restrictOnDelete();
            $table->foreignId('destino_setor_id')->constrained('setores')->restrictOnDelete();
            $table->text('despacho');
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('data_hora')->useCurrent()->index('idx_tramitacoes_data_hora');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramitacoes');
    }
};

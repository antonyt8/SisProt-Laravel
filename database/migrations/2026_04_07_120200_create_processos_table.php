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
        Schema::create('processos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_protocolo', 20)->unique();
            $table->string('interessado_nome', 100);
            $table->string('interessado_cpf', 11)->index('idx_processos_cpf');
            $table->string('assunto');
            $table->enum('status', ['aberto', 'em_tramitacao', 'finalizado'])->default('aberto')->index('idx_processos_status');
            $table->foreignId('setor_atual_id')->constrained('setores')->restrictOnDelete()->index('idx_processos_setor');
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processos');
    }
};

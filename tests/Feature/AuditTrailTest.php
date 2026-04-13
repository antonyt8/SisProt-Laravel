<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Processo;
use App\Models\Setor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_auditoria_e_persistida_em_tabela_dedicada(): void
    {
        $setor = Setor::create([
            'nome' => 'Protocolo Geral',
            'ativo' => true,
        ]);

        $admin = User::create([
            'nome' => 'Administrador',
            'email' => 'admin@sisprot.local',
            'senha' => 'admin123',
            'setor_id' => $setor->id,
            'ativo' => true,
            'perfil' => 'admin',
        ]);

        $loginResponse = $this->post(route('login.attempt'), [
            'email' => 'admin@sisprot.local',
            'senha' => 'admin123',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->actingAs($admin)->post(route('processos.store'), [
            'interessado_nome' => 'Maria Souza',
            'interessado_cpf' => '529.982.247-25',
            'assunto' => 'Solicitacao de acesso',
            'setor_atual_id' => $setor->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'evento' => 'login_sucesso',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'evento' => 'processo_criado',
        ]);

        $this->assertGreaterThanOrEqual(2, AuditLog::count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\Processo;
use App\Models\Setor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicConsultaTest extends TestCase
{
    use RefreshDatabase;

    public function test_consulta_publica_por_cpf_retorna_processo(): void
    {
        $setor = Setor::create([
            'nome' => 'Protocolo Geral',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'operador@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        Processo::create([
            'numero_protocolo' => '2026.04.0001',
            'interessado_nome' => 'Joao da Silva',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Pedido de teste',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->post(route('consulta.buscar'), [
            'modo' => 'cpf',
            'cpf' => '529.982.247-25',
        ]);

        $response->assertOk();
        $response->assertSee('2026.04.0001');
        $response->assertSee('Pedido de teste');
    }

    public function test_consulta_publica_valida_cpf(): void
    {
        $response = $this->post(route('consulta.buscar'), [
            'modo' => 'cpf',
            'cpf' => '11111111111',
        ]);

        $response->assertOk();
        $response->assertSee('CPF invalido');
    }

    public function test_consulta_publica_por_protocolo_retorna_processo(): void
    {
        $setor = Setor::create([
            'nome' => 'Protocolo Geral',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'operador-protocolo@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        Processo::create([
            'numero_protocolo' => '2026.05.0042',
            'interessado_nome' => 'Teste Protocolo',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Consulta por protocolo',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->post(route('consulta.buscar'), [
            'modo' => 'protocolo',
            'protocolo' => '2026.05.0042',
        ]);

        $response->assertOk();
        $response->assertSee('2026.05.0042');
        $response->assertSee('Consulta por protocolo');
    }
}

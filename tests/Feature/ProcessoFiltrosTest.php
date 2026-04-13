<?php

namespace Tests\Feature;

use App\Models\Processo;
use App\Models\Setor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessoFiltrosTest extends TestCase
{
    use RefreshDatabase;

    public function test_listagem_filtra_por_protocolo_e_status(): void
    {
        $setor = Setor::create([
            'nome' => 'Protocolo Geral',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'filtro@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        Processo::create([
            'numero_protocolo' => '2026.04.0001',
            'interessado_nome' => 'Maria',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Teste A',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        Processo::create([
            'numero_protocolo' => '2026.04.0002',
            'interessado_nome' => 'Joao',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Teste B',
            'status' => 'finalizado',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('processos.index', [
            'protocolo' => '0002',
            'status' => 'finalizado',
        ]));

        $response->assertOk();
        $response->assertSee('2026.04.0002');
        $response->assertDontSee('2026.04.0001');
    }

    public function test_listagem_filtra_por_cpf_setor_e_periodo(): void
    {
        $setor1 = Setor::create([
            'nome' => 'Gabinete',
            'ativo' => true,
        ]);

        $setor2 = Setor::create([
            'nome' => 'Financeiro',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'filtro2@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor1->id,
            'ativo' => true,
        ]);

        $processoAntigo = Processo::create([
            'numero_protocolo' => '2026.04.0101',
            'interessado_nome' => 'Maria',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Teste C',
            'status' => 'aberto',
            'setor_atual_id' => $setor1->id,
            'user_id' => $user->id,
        ]);

        $processoAntigo->forceFill([
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ])->save();

        $processoRecente = Processo::create([
            'numero_protocolo' => '2026.04.0102',
            'interessado_nome' => 'Joao',
            'interessado_cpf' => '12345678909',
            'assunto' => 'Teste D',
            'status' => 'aberto',
            'setor_atual_id' => $setor2->id,
            'user_id' => $user->id,
        ]);

        $processoRecente->forceFill([
            'created_at' => now(),
            'updated_at' => now(),
        ])->save();

        $response = $this->actingAs($user)->get(route('processos.index', [
            'cpf' => '529.982.247-25',
            'setor_id' => $setor1->id,
            'data_inicio' => now()->subDays(3)->toDateString(),
            'data_fim' => now()->subDay()->toDateString(),
        ]));

        $response->assertOk();
        $response->assertSee('2026.04.0101');
        $response->assertDontSee('2026.04.0102');
    }
}

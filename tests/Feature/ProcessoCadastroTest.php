<?php

namespace Tests\Feature;

use App\Models\Processo;
use App\Models\Setor;
use App\Models\Tramitacao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessoCadastroTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_autenticado_pode_cadastrar_processo_com_protocolo(): void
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

        $response = $this->actingAs($user)->post(route('processos.store'), [
            'interessado_nome' => 'Maria Souza',
            'interessado_cpf' => '529.982.247-25',
            'assunto' => 'Solicitacao de acesso',
            'setor_atual_id' => $setor->id,
        ]);

        $response->assertRedirect(route('processos.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('processos', 1);

        $processo = Processo::query()->first();
        $this->assertNotNull($processo);
        $this->assertSame('Maria Souza', $processo->interessado_nome);
        $this->assertSame('52998224725', $processo->interessado_cpf);
        $this->assertSame('aberto', $processo->status);
        $this->assertMatchesRegularExpression('/^\d{4}\.\d{2}\.\d{4}$/', $processo->numero_protocolo);

        $this->assertDatabaseHas('tramitacoes', [
            'processo_id' => $processo->id,
            'origem_setor_id' => $setor->id,
            'destino_setor_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $this->assertSame(1, Tramitacao::query()->where('processo_id', $processo->id)->count());
    }
}

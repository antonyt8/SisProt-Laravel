<?php

namespace Tests\Feature;

use App\Models\Processo;
use App\Models\Setor;
use App\Models\Tramitacao;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessoFluxosTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_ver_historico_do_processo(): void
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

        $processo = Processo::create([
            'numero_protocolo' => '2026.04.0001',
            'interessado_nome' => 'Maria Souza',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Pedido de acesso',
            'status' => 'em_tramitacao',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        Tramitacao::create([
            'processo_id' => $processo->id,
            'origem_setor_id' => $setor->id,
            'destino_setor_id' => $setor->id,
            'despacho' => 'Teste de tramitação',
            'user_id' => $user->id,
            'ip' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'data_hora' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('processos.historico', $processo));

        $response->assertOk();
        $response->assertSee('Histórico do processo');
        $response->assertSee('Teste de tramitação');
    }

    public function test_usuario_pode_finalizar_processo(): void
    {
        $setor = Setor::create([
            'nome' => 'Gabinete',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'operador2@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $processo = Processo::create([
            'numero_protocolo' => '2026.04.0002',
            'interessado_nome' => 'Jose Lima',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Documento',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->post(route('processos.finalizar', $processo));

        $response->assertRedirect(route('processos.index'));
        $this->assertDatabaseHas('processos', [
            'id' => $processo->id,
            'status' => 'finalizado',
        ]);
    }

    public function test_usuario_pode_excluir_logicamente_processo(): void
    {
        $setor = Setor::create([
            'nome' => 'Financeiro',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'operador3@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $processo = Processo::create([
            'numero_protocolo' => '2026.04.0003',
            'interessado_nome' => 'Ana Costa',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Exclusao teste',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(route('processos.destroy', $processo));

        $response->assertRedirect(route('processos.index'));
        $this->assertSoftDeleted('processos', [
            'id' => $processo->id,
        ]);
    }

    public function test_usuario_pode_editar_processo_aberto(): void
    {
        $setor = Setor::create([
            'nome' => 'Setor A',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Editor',
            'email' => 'editor@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $processo = Processo::create([
            'numero_protocolo' => '2026.04.0009',
            'interessado_nome' => 'Interessado Original',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Assunto original',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('processos.update', $processo), [
            'interessado_nome' => 'Interessado Atualizado',
            'interessado_cpf' => '529.982.247-25',
            'assunto' => 'Assunto atualizado',
            'setor_atual_id' => $setor->id,
        ]);

        $response->assertRedirect(route('processos.index'));
        $this->assertDatabaseHas('processos', [
            'id' => $processo->id,
            'interessado_nome' => 'Interessado Atualizado',
            'assunto' => 'Assunto atualizado',
            'interessado_cpf' => '52998224725',
        ]);
    }

    public function test_usuario_nao_pode_editar_processo_finalizado(): void
    {
        $setor = Setor::create([
            'nome' => 'Setor B',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Editor',
            'email' => 'editor2@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $processo = Processo::create([
            'numero_protocolo' => '2026.04.0010',
            'interessado_nome' => 'Interessado',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Assunto',
            'status' => 'finalizado',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('processos.update', $processo), [
            'interessado_nome' => 'Nao deve atualizar',
            'interessado_cpf' => '529.982.247-25',
            'assunto' => 'Nao deve atualizar',
            'setor_atual_id' => $setor->id,
        ]);

        $response->assertRedirect(route('processos.index'));
        $response->assertSessionHasErrors('processo');
    }

    public function test_usuario_pode_exportar_csv_e_pdf(): void
    {
        $setor = Setor::create([
            'nome' => 'Setor C',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Relator',
            'email' => 'relator@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        Processo::create([
            'numero_protocolo' => '2026.04.0011',
            'interessado_nome' => 'Relatorio',
            'interessado_cpf' => '52998224725',
            'assunto' => 'Exportacao',
            'status' => 'aberto',
            'setor_atual_id' => $setor->id,
            'user_id' => $user->id,
        ]);

        $csv = $this->actingAs($user)->get(route('relatorios.processos.csv'));
        $csv->assertOk();
        $csv->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv->assertSee('2026.04.0011');

        $pdf = $this->actingAs($user)->get(route('relatorios.processos.pdf'));
        $pdf->assertOk();
        $pdf->assertHeader('content-disposition', 'attachment; filename="relatorio-processos.pdf"');
    }
}

<?php

namespace Tests\Feature;

use App\Models\RecuperacaoSenha;
use App\Models\Setor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_solicitar_recuperacao_de_senha(): void
    {
        $setor = Setor::create([
            'nome' => 'Protocolo Geral',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Administrador',
            'email' => 'admin@sisprot.local',
            'senha' => 'admin123',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $response = $this->post(route('senha.request.send'), [
            'email' => 'admin@sisprot.local',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseCount('recuperacao_senhas', 1);
        $this->assertDatabaseHas('recuperacao_senhas', [
            'user_id' => $user->id,
            'usado' => 0,
        ]);
    }

    public function test_usuario_pode_redefinir_senha_com_token_valido(): void
    {
        $setor = Setor::create([
            'nome' => 'Gabinete',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Operador',
            'email' => 'operador@sisprot.local',
            'senha' => 'senhaAntiga123',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $token = 'token-teste-123';

        RecuperacaoSenha::create([
            'user_id' => $user->id,
            'token' => $token,
            'expira_em' => now()->addMinutes(30),
            'usado' => false,
        ]);

        $response = $this->get(route('senha.reset.form', ['token' => $token]));

        $response->assertOk();
        $response->assertSee('Redefinir senha');

        $response = $this->post(route('senha.reset.process'), [
            'token' => $token,
            'senha' => 'NovaSenha123',
            'senha_confirmation' => 'NovaSenha123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('NovaSenha123', $user->fresh()->senha));
        $this->assertDatabaseHas('recuperacao_senhas', [
            'token' => $token,
            'usado' => 1,
        ]);
    }
}

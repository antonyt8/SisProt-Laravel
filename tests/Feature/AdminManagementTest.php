<?php

namespace Tests\Feature;

use App\Models\Setor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pode_gerenciar_usuarios(): void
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
        ]);

        $response = $this->actingAs($admin)->post(route('usuarios.store'), [
            'nome' => 'Novo Usuario',
            'email' => 'novo@sisprot.local',
            'senha' => 'senha12345',
            'setor_id' => $setor->id,
            'perfil' => 'protocolo',
        ]);

        $response->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'novo@sisprot.local',
            'ativo' => 1,
        ]);

        $usuario = User::where('email', 'novo@sisprot.local')->firstOrFail();

        $this->actingAs($admin)->post(route('usuarios.inativar', $usuario))->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'ativo' => 0,
        ]);

        $this->actingAs($admin)->post(route('usuarios.ativar', $usuario))->assertRedirect(route('usuarios.index'));
        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'ativo' => 1,
        ]);
    }

    public function test_admin_pode_gerenciar_setores(): void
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
        ]);

        $response = $this->actingAs($admin)->post(route('setores.store'), [
            'nome' => 'Recursos Humanos',
        ]);

        $response->assertRedirect(route('setores.index'));
        $this->assertDatabaseHas('setores', [
            'nome' => 'Recursos Humanos',
            'ativo' => 1,
        ]);

        $novoSetor = Setor::where('nome', 'Recursos Humanos')->firstOrFail();

        $this->actingAs($admin)->put(route('setores.update', $novoSetor), [
            'nome' => 'RH Interno',
            'ativo' => 0,
        ])->assertRedirect(route('setores.index'));

        $this->assertDatabaseHas('setores', [
            'id' => $novoSetor->id,
            'nome' => 'RH Interno',
            'ativo' => 0,
        ]);

        $this->actingAs($admin)->post(route('setores.ativar', $novoSetor))->assertRedirect(route('setores.index'));
        $this->assertDatabaseHas('setores', [
            'id' => $novoSetor->id,
            'ativo' => 1,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Setor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_web_com_credenciais_validas(): void
    {
        $setor = Setor::create([
            'nome' => 'Gabinete',
            'ativo' => true,
        ]);

        User::create([
            'nome' => 'Usuario Teste',
            'email' => 'usuario@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'usuario@sisprot.local',
            'senha' => '12345678',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_area_admin_exige_gate_admin_access(): void
    {
        $setor = Setor::create([
            'nome' => 'Financeiro',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Usuario Comum',
            'email' => 'comum@sisprot.local',
            'senha' => '12345678',
            'setor_id' => $setor->id,
            'ativo' => true,
        ]);

        $response = $this->actingAs($user)->get(route('admin.panel'));

        $response->assertForbidden();
    }

    public function test_login_rehash_senha_legada_em_texto_puro(): void
    {
        $setor = Setor::create([
            'nome' => 'Protocolo Geral',
            'ativo' => true,
        ]);

        $user = User::create([
            'nome' => 'Admin Legado',
            'email' => 'admin@sisprot.local',
            'senha' => 'admin123',
            'setor_id' => $setor->id,
            'ativo' => true,
            'perfil' => 'admin',
        ]);

        DB::table('users')
            ->where('id', $user->id)
            ->update(['senha' => 'admin123']);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@sisprot.local',
            'senha' => 'admin123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $senhaPersistida = (string) DB::table('users')->where('id', $user->id)->value('senha');
        $this->assertNotSame('admin123', $senhaPersistida);
        $this->assertTrue(Hash::check('admin123', $senhaPersistida));
    }
}

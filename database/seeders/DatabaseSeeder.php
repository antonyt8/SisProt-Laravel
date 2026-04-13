<?php

namespace Database\Seeders;

use App\Models\Setor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $setores = [
            'Protocolo Geral',
            'Gabinete',
            'Financeiro',
            'Recursos Humanos',
        ];

        foreach ($setores as $nomeSetor) {
            Setor::firstOrCreate(['nome' => $nomeSetor], ['ativo' => true]);
        }

        $setorProtocolo = Setor::where('nome', 'Protocolo Geral')->first();

        User::updateOrCreate([
            'email' => 'admin@sisprot.local',
        ], [
            'nome' => 'Administrador',
            'senha' => 'admin123',
            'setor_id' => $setorProtocolo?->id,
            'ativo' => true,
            'perfil' => 'admin',
        ]);
    }
}

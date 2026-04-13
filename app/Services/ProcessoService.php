<?php

namespace App\Services;

use App\Models\Processo;
use App\Models\Setor;
use App\Models\Tramitacao;
use App\Models\User;
use App\Services\AuditService;
use App\Support\CpfValidator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProcessoService
{
    public function criar(array $dados, User $usuario): Processo
    {
        return DB::transaction(function () use ($dados, $usuario): Processo {
            $cpf = CpfValidator::normalize($dados['interessado_cpf']);

            if (! CpfValidator::isValid($cpf)) {
                throw ValidationException::withMessages([
                    'interessado_cpf' => 'CPF invalido.',
                ]);
            }

            $setor = Setor::query()
                ->whereKey($dados['setor_atual_id'])
                ->where('ativo', true)
                ->first();

            if (! $setor) {
                throw new ModelNotFoundException('Setor ativo nao encontrado.');
            }

            $prefixo = now()->format('Y.m');
            $ultimoProtocolo = Processo::query()
                ->where('numero_protocolo', 'like', $prefixo . '.%')
                ->lockForUpdate()
                ->orderByDesc('numero_protocolo')
                ->value('numero_protocolo');

            $sequencial = 1;

            if (is_string($ultimoProtocolo) && str_contains($ultimoProtocolo, '.')) {
                $partes = explode('.', $ultimoProtocolo);
                $sequencial = ((int) ($partes[2] ?? 0)) + 1;
            }

            $processo = Processo::create([
                'numero_protocolo' => sprintf('%s.%04d', $prefixo, $sequencial),
                'interessado_nome' => $dados['interessado_nome'],
                'interessado_cpf' => $cpf,
                'assunto' => $dados['assunto'],
                'status' => 'aberto',
                'setor_atual_id' => $setor->id,
                'user_id' => $usuario->id,
            ]);

            // Registra evento inicial para alimentar a timeline global/historico.
            Tramitacao::create([
                'processo_id' => $processo->id,
                'origem_setor_id' => $setor->id,
                'destino_setor_id' => $setor->id,
                'despacho' => 'Abertura do processo.',
                'user_id' => $usuario->id,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'data_hora' => now(),
            ]);

            AuditService::registrar('processo_criado', $usuario, [
                'numero_protocolo' => $processo->numero_protocolo,
                'setor_atual_id' => $setor->id,
            ], $processo, request()->ip(), request()->userAgent());

            return $processo;
        });
    }
}

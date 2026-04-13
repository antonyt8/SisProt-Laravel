<?php

namespace App\Http\Controllers;

use App\Models\Processo;
use App\Support\CpfValidator;
use App\Support\MensagemSistema;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicConsultaController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'consultado' => false,
            'processos' => collect(),
            'cpf' => '',
            'protocolo' => '',
            'modo' => 'cpf',
        ]);
    }

    public function consultar(Request $request): View
    {
        $validated = $request->validate([
            'modo' => ['required', 'in:cpf,protocolo'],
            'cpf' => ['nullable', 'string'],
            'protocolo' => ['nullable', 'string', 'max:20'],
        ]);

        $modo = $validated['modo'];
        $cpf = '';
        $protocolo = '';

        if ($modo === 'cpf') {
            if (! is_string($validated['cpf'] ?? null) || ! CpfValidator::isValid((string) $validated['cpf'])) {
                return view('home', [
                    'consultado' => false,
                    'processos' => collect(),
                    'cpf' => (string) ($validated['cpf'] ?? ''),
                    'protocolo' => (string) ($validated['protocolo'] ?? ''),
                    'modo' => $modo,
                ])->withErrors(['cpf' => MensagemSistema::CPF_INVALIDO]);
            }

            $cpf = CpfValidator::normalize((string) $validated['cpf']);

            $processos = Processo::query()
                ->where('interessado_cpf', $cpf)
                ->orderByDesc('created_at')
                ->get(['numero_protocolo', 'assunto', 'status', 'created_at']);
        } else {
            $protocoloInput = trim((string) ($validated['protocolo'] ?? ''));

            if (! preg_match('/^\d{4}\.\d{2}\.\d{4}$/', $protocoloInput)) {
                return view('home', [
                    'consultado' => false,
                    'processos' => collect(),
                    'cpf' => (string) ($validated['cpf'] ?? ''),
                    'protocolo' => $protocoloInput,
                    'modo' => $modo,
                ])->withErrors(['protocolo' => MensagemSistema::PROTOCOLO_INVALIDO]);
            }

            $protocolo = $protocoloInput;

            $processos = Processo::query()
                ->where('numero_protocolo', $protocolo)
                ->orderByDesc('created_at')
                ->get(['numero_protocolo', 'assunto', 'status', 'created_at']);
        }

        return view('home', [
            'consultado' => true,
            'processos' => $processos,
            'cpf' => $cpf,
            'protocolo' => $protocolo,
            'modo' => $modo,
        ]);
    }
}

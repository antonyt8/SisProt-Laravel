<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Processo;
use App\Models\Setor;
use App\Services\ProcessoService;
use App\Services\AuditService;
use App\Support\CpfValidator;
use App\Support\MensagemSistema;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProcessoController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Processo::class);

        $filtros = $request->validate([
            'protocolo' => ['nullable', 'string', 'max:20'],
            'cpf' => ['nullable', 'string', 'max:14'],
            'status' => ['nullable', Rule::in(['aberto', 'em_tramitacao', 'finalizado'])],
            'setor_id' => ['nullable', 'integer', Rule::exists('setores', 'id')],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date'],
        ]);

        $processos = Processo::query()
            ->with([
                'setorAtual:id,nome',
                'usuarioCriacao:id,nome',
            ])
            ->when($filtros['protocolo'] ?? null, function ($query, string $protocolo): void {
                $query->where('numero_protocolo', 'like', '%' . $protocolo . '%');
            })
            ->when($filtros['cpf'] ?? null, function ($query, string $cpf): void {
                $query->where('interessado_cpf', CpfValidator::normalize($cpf));
            })
            ->when($filtros['status'] ?? null, function ($query, string $status): void {
                $query->where('status', $status);
            })
            ->when($filtros['setor_id'] ?? null, function ($query, int $setorId): void {
                $query->where('setor_atual_id', $setorId);
            })
            ->when($filtros['data_inicio'] ?? null, function ($query, string $dataInicio): void {
                $query->where('created_at', '>=', $dataInicio . ' 00:00:00');
            })
            ->when($filtros['data_fim'] ?? null, function ($query, string $dataFim): void {
                $query->where('created_at', '<=', $dataFim . ' 23:59:59');
            })
            ->latest()
            ->paginate(15);

        $processos->appends($request->query());

        return view('processos.index', [
            'processos' => $processos,
            'filtros' => $filtros,
            'setores' => Setor::query()->where('ativo', true)->orderBy('nome')->get(['id', 'nome']),
        ]);
    }

    public function historico(Processo $processo): View
    {
        $this->authorize('view', $processo);

        $processo->load([
            'setorAtual:id,nome',
            'usuarioCriacao:id,nome',
            'tramitacoes' => function ($query): void {
                $query->with([
                    'origemSetor:id,nome',
                    'destinoSetor:id,nome',
                    'usuario:id,nome',
                ])->orderByDesc('data_hora');
            },
        ]);

        return view('processos.historico', [
            'processo' => $processo,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Processo::class);

        return view('processos.create', [
            'setores' => Setor::query()
                ->where('ativo', true)
                ->orderBy('nome')
                ->get(['id', 'nome']),
        ]);
    }

    public function store(Request $request, ProcessoService $service): RedirectResponse
    {
        $this->authorize('create', Processo::class);

        $validated = $request->validate([
            'interessado_nome' => ['required', 'string', 'max:100'],
            'interessado_cpf' => ['required', 'string', function (string $_attribute, mixed $value, \Closure $fail): void {
                if (! is_string($value) || ! CpfValidator::isValid($value)) {
                    $fail('CPF invalido.');
                }
            }],
            'assunto' => ['required', 'string', 'max:255'],
            'setor_atual_id' => [
                'required',
                Rule::exists('setores', 'id')->where('ativo', true),
            ],
        ], [
            'interessado_nome.required' => 'Informe o nome do interessado.',
            'assunto.required' => 'Informe o assunto do processo.',
            'setor_atual_id.required' => 'Selecione o setor inicial.',
            'setor_atual_id.exists' => MensagemSistema::SETOR_INVALIDO,
        ]);

        $processo = $service->criar($validated, $request->user());

        return redirect()
            ->route('processos.index')
            ->with('success', 'Processo cadastrado com sucesso. Protocolo ' . $processo->numero_protocolo . '.');
    }

    public function edit(Processo $processo): View|RedirectResponse
    {
        $this->authorize('update', $processo);

        if ($processo->trashed()) {
            return redirect()->route('processos.index')->withErrors([
                'processo' => MensagemSistema::PROCESSO_REMOVIDO,
            ]);
        }

        if ($processo->status !== 'aberto') {
            return redirect()->route('processos.index')->withErrors([
                'processo' => MensagemSistema::PROCESSO_NAO_EDITAVEL,
            ]);
        }

        return view('processos.edit', [
            'processo' => $processo,
            'setores' => Setor::query()->where('ativo', true)->orderBy('nome')->get(['id', 'nome']),
        ]);
    }

    public function update(Request $request, Processo $processo): RedirectResponse
    {
        $this->authorize('update', $processo);

        if ($processo->trashed()) {
            return redirect()->route('processos.index')->withErrors([
                'processo' => MensagemSistema::PROCESSO_REMOVIDO,
            ]);
        }

        if ($processo->status !== 'aberto') {
            return redirect()->route('processos.index')->withErrors([
                'processo' => MensagemSistema::PROCESSO_NAO_EDITAVEL,
            ]);
        }

        $validated = $request->validate([
            'interessado_nome' => ['required', 'string', 'max:100'],
            'interessado_cpf' => ['required', 'string', function (string $_attribute, mixed $value, \Closure $fail): void {
                if (! is_string($value) || ! CpfValidator::isValid($value)) {
                    $fail(MensagemSistema::CPF_INVALIDO);
                }
            }],
            'assunto' => ['required', 'string', 'max:255'],
            'setor_atual_id' => ['required', Rule::exists('setores', 'id')->where('ativo', true)],
        ], [
            'interessado_nome.required' => 'Informe o nome do interessado.',
            'assunto.required' => 'Informe o assunto do processo.',
            'setor_atual_id.required' => 'Selecione o setor atual do processo.',
            'setor_atual_id.exists' => MensagemSistema::SETOR_INVALIDO,
        ]);

        $processo->update([
            'interessado_nome' => $validated['interessado_nome'],
            'interessado_cpf' => CpfValidator::normalize($validated['interessado_cpf']),
            'assunto' => $validated['assunto'],
            'setor_atual_id' => (int) $validated['setor_atual_id'],
        ]);

        AuditService::registrar('processo_atualizado', $request->user(), [
            'numero_protocolo' => $processo->numero_protocolo,
        ], $processo, $request->ip(), $request->userAgent());

        return redirect()->route('processos.index')->with('success', 'Processo atualizado com sucesso.');
    }

    public function finalizar(Processo $processo): RedirectResponse
    {
        $this->authorize('update', $processo);

        if ($processo->trashed()) {
            return redirect()->route('processos.index')->withErrors([
                'processo' => MensagemSistema::PROCESSO_REMOVIDO,
            ]);
        }

        try {
            $processo->finalizar();
        } catch (\LogicException $exception) {
            return redirect()->route('processos.index')->withErrors([
                'processo' => $exception->getMessage(),
            ]);
        }

        AuditService::registrar('processo_finalizado', request()->user(), [
            'numero_protocolo' => $processo->numero_protocolo,
        ], $processo, request()->ip(), request()->userAgent());

        return redirect()
            ->route('processos.index')
            ->with('success', 'Processo finalizado com sucesso.');
    }

    public function destroy(Processo $processo): RedirectResponse
    {
        $this->authorize('delete', $processo);

        if ($processo->trashed()) {
            return redirect()->route('processos.index')->withErrors([
                'processo' => MensagemSistema::PROCESSO_REMOVIDO,
            ]);
        }

        $processo->delete();

        AuditService::registrar('processo_soft_delete', request()->user(), [
            'numero_protocolo' => $processo->numero_protocolo,
        ], $processo, request()->ip(), request()->userAgent());

        return redirect()
            ->route('processos.index')
            ->with('success', 'Processo removido logicamente com sucesso.');
    }

    public function exportCsv(Request $request): Response
    {
        $this->authorize('viewAny', Processo::class);

        $query = $this->aplicarFiltros(Processo::query()->with(['setorAtual:id,nome']), $request->all());
        $processos = $query->orderByDesc('created_at')->get();

        $lines = [
            'protocolo,interessado,cpf,assunto,status,setor,data_abertura',
        ];

        foreach ($processos as $processo) {
            $lines[] = sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"',
                $processo->numero_protocolo,
                str_replace('"', '""', $processo->interessado_nome),
                $processo->interessado_cpf,
                str_replace('"', '""', $processo->assunto),
                $processo->status,
                str_replace('"', '""', $processo->setorAtual?->nome ?? ''),
                optional($processo->created_at)->format('d/m/Y H:i')
            );
        }

        $content = implode("\n", $lines);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="relatorio-processos.csv"',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', Processo::class);

        $query = $this->aplicarFiltros(Processo::query()->with(['setorAtual:id,nome', 'usuarioCriacao:id,nome']), $request->all());
        $processos = $query->orderByDesc('created_at')->get();

        $pdf = Pdf::loadView('processos.relatorio-pdf', [
            'processos' => $processos,
            'filtros' => $request->all(),
            'geradoEm' => now(),
        ]);

        return $pdf->download('relatorio-processos.pdf');
    }

    private function aplicarFiltros($query, array $filtros)
    {
        return $query
            ->when($filtros['protocolo'] ?? null, function ($q, string $protocolo): void {
                $q->where('numero_protocolo', 'like', '%' . $protocolo . '%');
            })
            ->when($filtros['cpf'] ?? null, function ($q, string $cpf): void {
                $q->where('interessado_cpf', CpfValidator::normalize($cpf));
            })
            ->when($filtros['status'] ?? null, function ($q, string $status): void {
                $q->where('status', $status);
            })
            ->when($filtros['setor_id'] ?? null, function ($q, $setorId): void {
                $q->where('setor_atual_id', (int) $setorId);
            })
            ->when($filtros['data_inicio'] ?? null, function ($q, string $dataInicio): void {
                $q->where('created_at', '>=', $dataInicio . ' 00:00:00');
            })
            ->when($filtros['data_fim'] ?? null, function ($q, string $dataFim): void {
                $q->where('created_at', '<=', $dataFim . ' 23:59:59');
            });
    }
}

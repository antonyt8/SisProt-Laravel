<?php

namespace App\Http\Controllers;

use App\Models\Processo;
use App\Models\Tramitacao;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statusResumo = Processo::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tramitacoesRecentes = Tramitacao::query()
            ->with([
                'processo:id,numero_protocolo,assunto',
                'origemSetor:id,nome',
                'destinoSetor:id,nome',
                'usuario:id,nome',
            ])
            ->orderByDesc('data_hora')
            ->limit(8)
            ->get();

        return view('dashboard', [
            'metricas' => [
                'total_processos' => Processo::count(),
                'abertos' => (int) ($statusResumo['aberto'] ?? 0),
                'em_tramitacao' => (int) ($statusResumo['em_tramitacao'] ?? 0),
                'finalizados' => (int) ($statusResumo['finalizado'] ?? 0),
            ],
            'tramitacoesRecentes' => $tramitacoesRecentes,
        ]);
    }

    public function admin(): View
    {
        return view('admin');
    }

    public function historico(Request $request): View
    {
        $filtros = $request->validate([
            'protocolo' => ['nullable', 'string', 'max:20'],
        ]);

        $tramitacoes = Tramitacao::query()
            ->with([
                'processo:id,numero_protocolo,assunto,status',
                'origemSetor:id,nome',
                'destinoSetor:id,nome',
                'usuario:id,nome',
            ])
            ->when($filtros['protocolo'] ?? null, function ($query, string $protocolo): void {
                $query->whereHas('processo', function ($q) use ($protocolo): void {
                    $q->where('numero_protocolo', 'like', '%' . $protocolo . '%');
                });
            })
            ->orderByDesc('data_hora')
            ->paginate(20)
            ->appends($request->query());

        return view('dashboard-historico', [
            'tramitacoes' => $tramitacoes,
            'filtros' => $filtros,
        ]);
    }
}

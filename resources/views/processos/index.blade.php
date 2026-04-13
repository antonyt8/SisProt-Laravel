<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Processos - SisProt</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Scrollbar suave e moderna */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 min-h-screen flex flex-col">

    <!-- Topbar / Header (Midnight Enterprise) -->
    <header class="bg-slate-950 text-white border-b border-slate-800 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Branding -->
            <div class="flex items-center gap-4">
                <div class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-blue-600 text-white shadow-inner">
                    <x-sisprot-icon class="h-5 w-5" />
                </div>
                <div class="flex flex-col justify-center">
                    <h1 class="text-lg font-bold tracking-tight leading-tight">SisProt</h1>
                    <span class="text-[10px] text-slate-400 font-medium uppercase tracking-widest leading-tight">Sistema de Protocolos</span>
                </div>
            </div>

            <!-- Voltar ao Dashboard & User -->
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="{{ route('dashboard') }}" class="hidden sm:flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-white transition-colors">
                    <x-sisprot-icon class="h-4 w-4" />
                    Voltar ao Painel
                </a>

                <div class="w-px h-6 bg-slate-800 hidden sm:block"></div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-slate-100">{{ auth()->user()->nome ?? 'UsuÃ¡rio' }}</p>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 font-bold text-xs">
                        {{ strtoupper(substr(auth()->user()->nome ?? 'U', 0, 1)) }}
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- Header da PÃ¡gina & AÃ§Ãµes Principais -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashboard') }}" class="sm:hidden mb-2 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
                    <x-sisprot-icon class="h-3 w-3" />
                    Voltar
                </a>
                <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                    Gestão de Processos
                </h1>
                <p class="text-sm text-slate-500 mt-1">Consulte, filtre e gerencie todos os protocolos do sistema.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a href="{{ route('relatorios.processos.csv', request()->query()) }}" class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 px-4 rounded-xl transition-colors shadow-sm text-sm">
                    <x-sisprot-icon class="h-4 w-4 text-emerald-600" />
                    <span class="hidden sm:inline">Exportar CSV</span>
                    <span class="sm:hidden">CSV</span>
                </a>
                <a href="{{ route('relatorios.processos.pdf', request()->query()) }}" class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 px-4 rounded-xl transition-colors shadow-sm text-sm">
                    <x-sisprot-icon class="h-4 w-4 text-rose-500" />
                    <span class="hidden sm:inline">Exportar PDF</span>
                    <span class="sm:hidden">PDF</span>
                </a>
                <a href="{{ route('processos.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-xl transition-colors shadow-sm shadow-blue-600/20 text-sm">
                    <x-sisprot-icon class="h-4 w-4" />
                    Novo processo
                </a>
            </div>
        </div>

        <!-- Alertas de Sucesso/Erro -->
        @if (session('success'))
            <div class="p-4 rounded-xl flex items-start gap-3 bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-sm">
                <x-sisprot-icon class="h-5 w-5 flex-shrink-0 mt-0.5 text-emerald-600" />
                <p class="font-medium text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl flex items-start gap-3 bg-rose-50 text-rose-800 border border-rose-200 shadow-sm animate-pulse">
                <x-sisprot-icon class="h-5 w-5 flex-shrink-0 mt-0.5 text-rose-600" />
                <p class="font-medium text-sm">{{ $errors->first() }}</p>
            </div>
        @endif

        <!-- Formulário de Filtros -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6">
            <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <x-sisprot-icon class="h-4 w-4" />
                Filtros de Pesquisa
            </h2>

            <form method="get" action="{{ route('processos.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
                <input type="text" name="protocolo" placeholder="Nº do Protocolo" value="{{ $filtros['protocolo'] ?? '' }}" class="w-full bg-slate-50 border border-slate-300 text-slate-900 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all text-sm">

                <input type="text" name="cpf" placeholder="CPF" value="{{ $filtros['cpf'] ?? '' }}" class="w-full bg-slate-50 border border-slate-300 text-slate-900 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all text-sm">

                <select name="status" class="w-full bg-slate-50 border border-slate-300 text-slate-900 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all text-sm appearance-none">
                    <option value="">Todos os status</option>
                    <option value="aberto" @selected(($filtros['status'] ?? '') === 'aberto')>Aberto</option>
                    <option value="em_tramitacao" @selected(($filtros['status'] ?? '') === 'em_tramitacao')>Em tramitação</option>
                    <option value="finalizado" @selected(($filtros['status'] ?? '') === 'finalizado')>Finalizado</option>
                </select>

                <select name="setor_id" class="w-full bg-slate-50 border border-slate-300 text-slate-900 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all text-sm appearance-none">
                    <option value="">Todos os setores</option>
                    @foreach ($setores as $setor)
                        <option value="{{ $setor->id }}" @selected((string)($filtros['setor_id'] ?? '') === (string)$setor->id)>{{ $setor->nome }}</option>
                    @endforeach
                </select>

                <input type="date" name="data_inicio" value="{{ $filtros['data_inicio'] ?? '' }}" title="Data InÃ­cio" class="w-full bg-slate-50 border border-slate-300 text-slate-600 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all text-sm">

                <input type="date" name="data_fim" value="{{ $filtros['data_fim'] ?? '' }}" title="Data Fim" class="w-full bg-slate-50 border border-slate-300 text-slate-600 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all text-sm">

                <!-- BotÃµes do Filtro -->
                <div class="sm:col-span-2 md:col-span-3 xl:col-span-6 flex flex-wrap gap-3 justify-end mt-2">
                    <a href="{{ route('processos.index') }}" class="inline-flex items-center justify-center text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 font-semibold py-2.5 px-5 rounded-xl transition-colors text-sm shadow-sm">
                        Limpar Filtros
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-8 rounded-xl transition-colors shadow-sm focus:ring-4 focus:ring-indigo-600/20 outline-none text-sm">
                        <x-sisprot-icon class="h-4 w-4" />
                        Buscar
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabela de Resultados -->
        <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600 whitespace-nowrap">
                    <thead class="text-xs uppercase bg-slate-50 border-b border-slate-200 text-slate-500 tracking-wider">
                        <tr class="bg-gray-200">
    <th scope="col" class="px-6 py-4 font-semibold">Protocolo</th>
    <th scope="col" class="px-6 py-4 font-semibold">Interessado</th>
    <th scope="col" class="px-6 py-4 font-semibold">Status</th>
    <th scope="col" class="px-6 py-4 font-semibold">Setor atual</th>
    <th scope="col" class="px-6 py-4 font-semibold">Criado por</th>
    <th scope="col" class="px-6 py-4 font-semibold text-right">Ações</th>
</tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($processos as $processo)
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="font-mono bg-slate-100 text-slate-700 px-2 py-1 rounded text-xs font-bold border border-slate-200">
                                        {{ $processo->numero_protocolo }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800">{{ $processo->interessado_nome }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusFormat = strtolower($processo->status);
                                        $badgeClass = match($statusFormat) {
                                            'finalizado', 'concluÃ­do' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'aberto' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-blue-50 text-blue-700 border-blue-200'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border uppercase tracking-widest {{ $badgeClass }}">
                                        {{ $processo->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5 font-medium text-slate-700">
                                        <x-sisprot-icon class="h-4 w-4 text-slate-400" />
                                        {{ $processo->setorAtual?->nome ?? 'Não alocado' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 font-medium">
                                    {{ $processo->usuarioCriacao?->nome ?? 'Sistema' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-100 sm:opacity-40 group-hover:opacity-100 transition-opacity">

                                        <!-- Histórico -->
                                        <a href="{{ route('processos.historico', $processo) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-colors" title="Ver Histórico do Processo">
                                            <x-sisprot-icon class="h-4 w-4" />
                                        </a>

                                        <!-- Editar -->
                                        <a href="{{ route('processos.edit', $processo) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 hover:text-indigo-800 transition-colors" title="Editar Processo">
                                            <x-sisprot-icon class="h-4 w-4" />
                                        </a>

                                        <!-- Finalizar -->
                                        @if(strtolower($processo->status) !== 'finalizado')
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-800 transition-colors"
                                            title="Finalizar Processo"
                                            data-finalizar-action="{{ route('processos.finalizar', $processo) }}"
                                            data-finalizar-protocolo="{{ $processo->numero_protocolo }}"
                                            data-finalizar-assunto="{{ $processo->assunto }}"
                                            onclick="abrirModalFinalizacao(this)"
                                        >
                                            <x-sisprot-icon class="h-4 w-4" />
                                        </button>
                                        @endif

                                        <!-- Excluir -->
                                        <form method="post" action="{{ route('processos.destroy', $processo) }}" class="inline m-0" onsubmit="return confirm('ATENÃ‡ÃƒO: Deseja remover logicamente este processo do sistema?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-800 transition-colors" title="Excluir Processo">
                                                <x-sisprot-icon class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <x-sisprot-icon class="h-12 w-12 text-slate-300 mx-auto mb-3" />
                                    <p class="text-slate-500 font-medium">Nenhum processo encontrado com os filtros atuais.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginação -->
            @if ($processos->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $processos->links() }}
                </div>
            @endif
        </section>

    </main>

    <!-- Modal de confirmação de finalização -->
    <div id="modal-finalizacao" class="fixed inset-0 z-[60] hidden items-center justify-center px-4">
        <button type="button" class="absolute inset-0 bg-slate-950/60" aria-label="Fechar modal de finalização" onclick="fecharModalFinalizacao()"></button>

        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            <div class="flex items-start gap-4 p-6 border-b border-slate-100">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <x-sisprot-icon class="h-5 w-5" />
                </div>
                <div class="flex-1">
                    <h2 class="text-lg font-bold text-slate-900">Finalizar processo</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Confirme a finalização antes de seguir com a ação.
                    </p>
                </div>
                <button type="button" class="text-slate-400 hover:text-slate-600 transition-colors" onclick="fecharModalFinalizacao()" aria-label="Fechar modal">
                    <x-sisprot-icon class="h-5 w-5" />
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                    <p class="text-sm text-slate-600">Você está prestes a finalizar o processo:</p>
                    <p class="mt-1 font-semibold text-slate-900" id="modal-finalizacao-protocolo">-</p>
                    <p class="mt-1 text-sm text-slate-500" id="modal-finalizacao-assunto">-</p>
                </div>

                <p class="text-sm text-slate-600">
                    Depois de finalizado, o processo não poderá voltar para o status anterior por esta tela.
                </p>

                <form id="form-finalizar-processo" method="post" action="">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                        <button type="button" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors" onclick="fecharModalFinalizacao()">
                            Cancelar
                        </button>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-600/20">
                            <x-sisprot-icon class="h-4 w-4" />
                            Confirmar finalização
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-auto py-6 bg-transparent text-center text-xs text-slate-400">
        <p>&copy; <?php echo date('Y'); ?> SisProt &bull; Departamento de Tecnologia e Informação</p>
    </footer>

    <script>
        function abrirModalFinalizacao(botao) {
            const modal = document.getElementById('modal-finalizacao');
            const form = document.getElementById('form-finalizar-processo');
            const protocolo = document.getElementById('modal-finalizacao-protocolo');
            const assunto = document.getElementById('modal-finalizacao-assunto');

            form.action = botao.dataset.finalizarAction;
            protocolo.textContent = botao.dataset.finalizarProtocolo || '-';
            assunto.textContent = botao.dataset.finalizarAssunto || '-';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function fecharModalFinalizacao() {
            const modal = document.getElementById('modal-finalizacao');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                fecharModalFinalizacao();
            }
        });
    </script>

</body>
</html>


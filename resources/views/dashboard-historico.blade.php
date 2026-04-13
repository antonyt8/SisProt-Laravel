<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Timeline global - SisProt</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

<!-- HEADER -->
<header class="bg-slate-950 text-white border-b border-slate-800 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">

        <div class="flex items-center gap-4">
            <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center">
                📄
            </div>
            <div>
                <h1 class="text-lg font-bold">SisProt</h1>
                <span class="text-[10px] text-slate-400 uppercase tracking-widest">Sistema de Protocolos</span>
            </div>
        </div>

        <a href="{{ route('dashboard') }}"
           class="text-sm text-slate-300 hover:text-white transition">
           ← Voltar
        </a>
    </div>
</header>

<!-- CONTEÚDO -->
<main class="flex-grow max-w-5xl mx-auto w-full px-4 py-8 space-y-6">

    <!-- TÍTULO -->
    <div>
        <h1 class="text-2xl font-bold">Timeline de Tramitações</h1>
        <p class="text-sm text-slate-500">Acompanhe todo o histórico dos processos</p>
    </div>

    <!-- FILTRO -->
    <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <form method="get" action="{{ route('dashboard.historico') }}"
              class="flex flex-wrap gap-3 items-center">

            <input type="text" name="protocolo"
                value="{{ $filtros['protocolo'] ?? '' }}"
                placeholder="Filtrar por protocolo"
                class="bg-slate-50 border border-slate-300 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">

            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-semibold">
                Filtrar
            </button>

            <a href="{{ route('dashboard.historico') }}"
               class="px-4 py-2 text-sm rounded-xl border bg-white hover:bg-slate-50">
               Limpar
            </a>
        </form>
    </section>

    <!-- TIMELINE -->
    <section class="relative">

        <!-- linha vertical -->
        <div class="absolute left-4 top-0 bottom-0 w-[2px] bg-slate-200"></div>

        <div class="space-y-6">

        @forelse ($tramitacoes as $tramitacao)

            <div class="relative pl-12">

                <!-- bolinha -->
                <div class="absolute left-[6px] top-3 w-4 h-4 bg-indigo-600 rounded-full border-4 border-white shadow"></div>

                <!-- CARD -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">

                    <!-- topo -->
                    <div class="flex justify-between items-start gap-3 flex-wrap">
                        <span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded border">
                            {{ $tramitacao->processo?->numero_protocolo ?? '-' }}
                        </span>

                        <span class="text-xs text-slate-500">
                            {{ $tramitacao->data_hora?->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <!-- assunto -->
                    <h2 class="mt-2 font-semibold text-slate-800">
                        {{ $tramitacao->processo?->assunto ?? '-' }}
                    </h2>

                    <!-- fluxo -->
                    <div class="mt-3 text-sm text-slate-600">
                        <span class="font-medium text-slate-700">De:</span>
                        {{ $tramitacao->origemSetor?->nome ?? '-' }}

                        <span class="mx-2">→</span>

                        <span class="font-medium text-slate-700">Para:</span>
                        {{ $tramitacao->destinoSetor?->nome ?? '-' }}
                    </div>

                    <!-- responsável -->
                    <p class="text-sm text-slate-500 mt-1">
                        👤 {{ $tramitacao->usuario?->nome ?? '-' }}
                    </p>

                    <!-- despacho -->
                    @if($tramitacao->despacho)
                        <div class="mt-3 bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm text-slate-700">
                            {{ $tramitacao->despacho }}
                        </div>
                    @endif

                </div>
            </div>

        @empty

            <div class="text-center py-10 text-slate-500">
                Nenhuma tramitação encontrada.
            </div>

        @endforelse

        </div>
    </section>

    <!-- PAGINAÇÃO -->
    <div>
        {{ $tramitacoes->links() }}
    </div>

</main>

<!-- FOOTER -->
<footer class="text-center text-xs text-slate-400 py-6">
    © {{ date('Y') }} SisProt
</footer>

</body>
</html>

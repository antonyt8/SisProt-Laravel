<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel do SisProt</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Topbar / Header -->
    <header class="bg-slate-900 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-600 text-white hidden sm:flex">
                    <x-sisprot-icon class="h-6 w-6" />
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight">SisProt</h1>
                    <p class="text-xs text-slate-400 mt-0.5">
                        OlÃ¡, <span class="text-slate-200 font-medium">{{ auth()->user()->nome }}</span>
                        @can('admin-access')
                            <span class="ml-1 px-1.5 py-0.5 bg-amber-500/20 text-amber-400 rounded text-[10px] uppercase font-bold tracking-wider">Admin</span>
                        @endcan
                    </p>
                </div>
            </div>

            <!-- Logout -->
            <form method="post" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="flex items-center gap-2 bg-red-600/90 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors focus:ring-4 focus:ring-red-600/30 outline-none">
                    <x-sisprot-icon class="h-4 w-4 hidden sm:block" />
                    Sair
                </button>
            </form>
        </div>
    </header>

    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- Cards de MÃ©tricas (KPIs) -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            <!-- Total -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="bg-blue-50 text-blue-600 p-3 rounded-xl">
                    <x-sisprot-icon class="h-8 w-8" />
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total de Processos</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $metricas['total_processos'] }}</p>
                </div>
            </div>

            <!-- Abertos -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="bg-amber-50 text-amber-500 p-3 rounded-xl">
                    <x-sisprot-icon class="h-8 w-8" />
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Abertos</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $metricas['abertos'] }}</p>
                </div>
            </div>

            <!-- Em tramitação -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="bg-indigo-50 text-indigo-500 p-3 rounded-xl">
                    <x-sisprot-icon class="h-8 w-8" />
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Em tramitação</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $metricas['em_tramitacao'] }}</p>
                </div>
            </div>

            <!-- Finalizados -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="bg-emerald-50 text-emerald-500 p-3 rounded-xl">
                    <x-sisprot-icon class="h-8 w-8" />
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Finalizados</p>
                    <p class="text-2xl font-bold text-slate-800">{{ $metricas['finalizados'] }}</p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- AÃ§Ãµes RÃ¡pidas (Coluna menor) -->
            <section class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                    <h2 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-2">
                        <x-sisprot-icon class="h-5 w-5 text-slate-400" />
                        Ações Rápidas
                    </h2>

                    <div class="flex flex-col gap-3">
                        <a href="{{ route('processos.create') }}" class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors shadow-sm text-sm">
                            <x-sisprot-icon class="h-4 w-4" />
                            Novo processo
                        </a>
                        <a href="{{ route('processos.index') }}" class="flex items-center justify-center gap-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm">
                            Listar processos
                        </a>
                        <a href="{{ route('dashboard.historico') }}" class="flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm">
                            Timeline global
                        </a>
                        <a href="{{ route('consulta.form') }}" class="flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm" target="_blank">
                            Consulta pública (Portal)
                        </a>

                        @can('admin-access')
                            <div class="w-full mt-4 mb-2 border-t border-slate-100"></div>
                            <h3 class="w-full text-xs font-bold text-red-500 uppercase tracking-wider mb-1 flex items-center gap-1">
                                <x-sisprot-icon class="h-3.5 w-3.5" />
                                Administração
                            </h3>
                            <a href="{{ route('admin.panel') }}" class="flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm">
                                Área administrativa
                            </a>
                            <div class="grid grid-cols-2 gap-3 mt-1">
                                <a href="{{ route('usuarios.index') }}" class="flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold py-2 px-2 rounded-xl transition-colors text-xs text-center">
                                    Usuários
                                </a>
                                <a href="{{ route('setores.index') }}" class="flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold py-2 px-2 rounded-xl transition-colors text-xs text-center">
                                    Setores
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </section>

            <!-- Últimas tramitações (Coluna maior) -->
            <section class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex justify-between items-center">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <x-sisprot-icon class="h-5 w-5 text-slate-400" />
                            Últimas Tramitações
                        </h2>
                    </div>

                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse ($tramitacoesRecentes as $tram)
                                <div class="flex items-start gap-4 p-4 rounded-xl border border-slate-100 bg-slate-50 hover:bg-white hover:border-slate-200 transition-all hover:shadow-sm">
                                    <div class="mt-1 bg-white p-2 rounded-lg border border-slate-200 text-slate-400 shadow-sm">
                                        <x-sisprot-icon class="h-5 w-5" />
                                    </div>
                                    <div class="flex-grow">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                                            <p class="font-bold text-slate-800 text-sm">
                                                <span class="font-mono bg-slate-200 text-slate-700 px-1.5 py-0.5 rounded text-xs mr-1">{{ $tram->processo?->numero_protocolo ?? '-' }}</span>
                                                {{ $tram->processo?->assunto ?? 'Assunto não informado' }}
                                            </p>
                                            <span class="text-xs font-medium text-slate-400 whitespace-nowrap">
                                                {{ $tram->data_hora?->format('d/m/Y H:i') }}
                                            </span>
                                        </div>

                                        <div class="flex items-center flex-wrap gap-2 text-sm text-slate-600 mt-2">
                                            <span class="font-medium bg-white px-2 py-1 rounded-md border border-slate-200 shadow-sm">{{ $tram->origemSetor?->nome ?? 'InÃ­cio' }}</span>
                                            <x-sisprot-icon class="h-4 w-4 text-slate-400" />
                                            <span class="font-medium bg-white px-2 py-1 rounded-md border border-slate-200 shadow-sm">{{ $tram->destinoSetor?->nome ?? 'Fim' }}</span>
                                        </div>

                                        <p class="text-xs text-slate-500 mt-3 flex items-center gap-1">
                                            <x-sisprot-icon class="h-3.5 w-3.5" />
                                            Movido por: <span class="font-medium text-slate-700">{{ $tram->usuario?->nome ?? 'Sistema' }}</span>
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 border border-dashed border-slate-300 rounded-xl bg-slate-50">
                                    <x-sisprot-icon class="h-10 w-10 text-slate-300 mx-auto mb-2" />
                                    <p class="text-slate-500 font-medium">Nenhuma tramitação registrada recentemente.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </main>

    <!-- Footer -->
    <footer class="mt-auto py-6 text-center text-xs text-slate-400">
        <p>&copy; <?php echo date('Y'); ?> Departamento de Tecnologia e Informação</p>
    </footer>

</body>
</html>


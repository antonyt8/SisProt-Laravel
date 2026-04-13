<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setores - SisProt</title>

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
                🏢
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
<main class="flex-grow max-w-6xl mx-auto w-full px-4 py-8 space-y-6">

    <!-- TOPO -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Gestão de Setores</h1>
            <p class="text-sm text-slate-500">Gerencie os setores do sistema</p>
        </div>

        <a href="{{ route('setores.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
            ➕ Novo setor
        </a>
    </div>

    <!-- ALERTA -->
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABELA -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">

                <!-- HEAD -->
                <thead class="text-xs uppercase bg-slate-50 border-b border-slate-200 text-slate-500 tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Setor</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Ações</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y divide-slate-100">

                @forelse ($setores as $setor)
                    <tr class="hover:bg-slate-50 transition">

                        <!-- NOME -->
                        <td class="px-6 py-4 font-medium text-slate-800">
                            {{ $setor->nome }}
                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-4">
                            @if($setor->ativo)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-widest">
                                    Ativo
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-widest">
                                    Inativo
                                </span>
                            @endif
                        </td>

                        <!-- AÇÕES -->
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">

                                <!-- EDITAR -->
                                <a href="{{ route('setores.edit', $setor) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition"
                                   title="Editar">
                                   ✏️
                                </a>

                                <!-- ATIVAR / INATIVAR -->
                                @if ($setor->ativo)
                                    <form method="post" action="{{ route('setores.inativar', $setor) }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition"
                                            title="Inativar">
                                            ⛔
                                        </button>
                                    </form>
                                @else
                                    <form method="post" action="{{ route('setores.ativar', $setor) }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition"
                                            title="Ativar">
                                            ✅
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-slate-500">
                            Nenhum setor encontrado.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINAÇÃO -->
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
            {{ $setores->links() }}
        </div>

    </section>

</main>

<!-- FOOTER -->
<footer class="text-center text-xs text-slate-400 py-6">
    © {{ date('Y') }} SisProt
</footer>

</body>
</html>

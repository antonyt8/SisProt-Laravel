<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários - SisProt</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

<!-- HEADER COMPLETO -->
<header class="bg-slate-950 text-white border-b border-slate-800 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">

        <!-- BRAND -->
        <div class="flex items-center gap-4">
            <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-inner">
                👥
            </div>
            <div>
                <h1 class="text-lg font-bold leading-tight">SisProt</h1>
                <span class="text-[10px] text-slate-400 uppercase tracking-widest">Sistema de Protocolos</span>
            </div>
        </div>

        <!-- USER -->
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-300 hover:text-white">
                ← Painel
            </a>

            <div class="hidden sm:block w-px h-6 bg-slate-800"></div>

            <div class="flex items-center gap-2">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold">{{ auth()->user()->nome ?? 'Usuário' }}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->nome ?? 'U', 0, 1)) }}
                </div>
            </div>
        </div>

    </div>
</header>

<!-- MAIN -->
<main class="flex-grow max-w-7xl mx-auto w-full px-4 py-8 space-y-6">

    <!-- HEADER DA PÁGINA -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Gestão de Usuários</h1>
            <p class="text-sm text-slate-500">Controle de acessos e permissões do sistema</p>
        </div>

        <a href="{{ route('usuarios.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
            ➕ Novo usuário
        </a>
    </div>

    <!-- ALERTA -->
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD TABELA -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600 whitespace-nowrap">

                <!-- HEAD -->
                <thead class="text-xs uppercase bg-slate-50 border-b border-slate-200 text-slate-500 tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Usuário</th>
                        <th class="px-6 py-4 font-semibold">Contato</th>
                        <th class="px-6 py-4 font-semibold">Setor</th>
                        <th class="px-6 py-4 font-semibold">Perfil</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Ações</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y divide-slate-100">

                @forelse ($usuarios as $usuario)
                    <tr class="hover:bg-slate-50 transition group">

                        <!-- USUÁRIO -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr($usuario->nome, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="font-semibold text-slate-800">
                                        {{ $usuario->nome }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <!-- EMAIL -->
                        <td class="px-6 py-4 text-slate-500 text-sm">
                            {{ $usuario->email }}
                        </td>

                        <!-- SETOR -->
                        <td class="px-6 py-4 font-medium text-slate-700">
                            {{ $usuario->setor?->nome ?? 'Não vinculado' }}
                        </td>

                        <!-- PERFIL -->
                        <td class="px-6 py-4">
                            @php
                                $perfil = strtolower($usuario->perfil);
                                $perfilClass = match($perfil) {
                                    'admin' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'gestor' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                };
                            @endphp

                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold border uppercase tracking-widest {{ $perfilClass }}">
                                {{ $usuario->perfil }}
                            </span>
                        </td>

                        <!-- STATUS -->
                        <td class="px-6 py-4">
                            @if($usuario->ativo)
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                    Ativo
                                </span>
                            @else
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200 uppercase">
                                    Inativo
                                </span>
                            @endif
                        </td>

                        <!-- AÇÕES -->
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-100 sm:opacity-40 group-hover:opacity-100 transition">

                                <!-- EDITAR -->
                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition"
                                   title="Editar">
                                   ✏️
                                </a>

                                <!-- TOGGLE STATUS -->
                                @if ($usuario->ativo)
                                    <form method="post" action="{{ route('usuarios.inativar', $usuario) }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition"
                                            title="Inativar">
                                            ⛔
                                        </button>
                                    </form>
                                @else
                                    <form method="post" action="{{ route('usuarios.ativar', $usuario) }}">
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
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            Nenhum usuário encontrado.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINAÇÃO -->
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
            {{ $usuarios->links() }}
        </div>

    </section>

</main>

<!-- FOOTER -->
<footer class="text-center text-xs text-slate-400 py-6">
    © {{ date('Y') }} SisProt • Departamento de TI
</footer>

</body>
</html>

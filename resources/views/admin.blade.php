<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - SisProt</title>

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

        <!-- BRAND -->
        <div class="flex items-center gap-4">
            <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-inner">
                ⚙️
            </div>
            <div>
                <h1 class="text-lg font-bold leading-tight">SisProt</h1>
                <span class="text-[10px] text-slate-400 uppercase tracking-widest">Painel Administrativo</span>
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
<main class="flex-grow max-w-6xl mx-auto w-full px-4 py-10 space-y-8">

    <!-- TÍTULO -->
    <div>
        <h1 class="text-2xl font-bold">Área Administrativa</h1>
        <p class="text-sm text-slate-500 mt-1">
            Acesso autorizado via <span class="font-semibold text-slate-700">admin-access</span>.
            Gerencie usuários, setores e permissões do sistema.
        </p>
    </div>

    <!-- INFO PERFIS -->
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <h2 class="text-xs uppercase font-bold text-slate-400 tracking-widest mb-3">
            Perfis do sistema
        </h2>

        <div class="flex flex-wrap gap-2">
            <span class="px-3 py-1 text-xs rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-bold">Admin</span>
            <span class="px-3 py-1 text-xs rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold">Protocolo</span>
            <span class="px-3 py-1 text-xs rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-bold">Setor</span>
            <span class="px-3 py-1 text-xs rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-bold">Consulta</span>
        </div>
    </div>

    <!-- CARDS DE AÇÕES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- USUÁRIOS -->
        <a href="{{ route('usuarios.index') }}"
           class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-indigo-300 transition">

            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl">
                    👥
                </div>

                <div>
                    <h3 class="font-semibold text-slate-800 group-hover:text-indigo-700 transition">
                        Gerenciar Usuários
                    </h3>
                    <p class="text-sm text-slate-500">
                        Controle de acessos e permissões
                    </p>
                </div>
            </div>

        </a>

        <!-- SETORES -->
        <a href="{{ route('setores.index') }}"
           class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-emerald-300 transition">

            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">
                    🏢
                </div>

                <div>
                    <h3 class="font-semibold text-slate-800 group-hover:text-emerald-700 transition">
                        Gerenciar Setores
                    </h3>
                    <p class="text-sm text-slate-500">
                        Organização estrutural do sistema
                    </p>
                </div>
            </div>

        </a>

    </div>

</main>

<!-- FOOTER -->
<footer class="text-center text-xs text-slate-400 py-6">
    © {{ date('Y') }} SisProt • Painel Administrativo
</footer>

</body>
</html>

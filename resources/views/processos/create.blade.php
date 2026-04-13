<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo processo - SisProt</title>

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
                <span class="text-[10px] text-slate-400 uppercase tracking-widest">Novo Processo</span>
            </div>
        </div>

        <a href="{{ route('processos.index') }}"
           class="text-sm text-slate-300 hover:text-white transition">
           ← Voltar
        </a>
    </div>
</header>

<!-- MAIN -->
<main class="flex-grow max-w-3xl mx-auto w-full px-4 py-10 space-y-6">

    <!-- TÍTULO -->
    <div>
        <h1 class="text-2xl font-bold">Cadastrar novo processo</h1>
        <p class="text-sm text-slate-500 mt-1">
            Preencha os dados do interessado e defina o setor inicial.
        </p>
    </div>

    <!-- FORM -->
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">

        <form method="post" action="{{ route('processos.store') }}" class="space-y-5">
            @csrf

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- NOME -->
                <div>
                    <label class="block text-sm font-semibold mb-1">Nome do interessado</label>
                    <input
                        type="text"
                        name="interessado_nome"
                        value="{{ old('interessado_nome') }}"
                        required maxlength="100"
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition"
                    >
                    @error('interessado_nome')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CPF -->
                <div>
                    <label class="block text-sm font-semibold mb-1">CPF</label>
                    <input
                        type="text"
                        name="interessado_cpf"
                        value="{{ old('interessado_cpf') }}"
                        required maxlength="14"
                        placeholder="000.000.000-00"
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition"
                    >
                    @error('interessado_cpf')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- ASSUNTO -->
            <div>
                <label class="block text-sm font-semibold mb-1">Assunto</label>
                <textarea
                    name="assunto"
                    required maxlength="255"
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 min-h-[120px] focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition"
                >{{ old('assunto') }}</textarea>
                @error('assunto')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- SETOR -->
            <div>
                <label class="block text-sm font-semibold mb-1">Setor inicial</label>
                <select
                    name="setor_atual_id"
                    required
                    class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition"
                >
                    <option value="">Selecione um setor</option>
                    @foreach ($setores as $setor)
                        <option value="{{ $setor->id }}" @selected(old('setor_atual_id') == $setor->id)>
                            {{ $setor->nome }}
                        </option>
                    @endforeach
                </select>
                @error('setor_atual_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- AÇÕES -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-200">

                <a href="{{ route('processos.index') }}"
                   class="text-sm text-slate-500 hover:text-slate-800 transition">
                   Cancelar
                </a>

                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
                    Cadastrar processo
                </button>

            </div>

        </form>

    </section>

</main>

<!-- FOOTER -->
<footer class="text-center text-xs text-slate-400 py-6">
    © {{ date('Y') }} SisProt • Sistema de Protocolos
</footer>

</body>
</html>

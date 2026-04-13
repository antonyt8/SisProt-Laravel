<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consulta Pública - SisProt</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col items-center justify-center p-4 relative">

    <!-- Navegação de Topo (Auth) -->
    <div class="absolute top-4 right-4 sm:top-6 sm:right-8">
        @auth
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 px-4 py-2 rounded-xl transition-colors shadow-sm">
                <x-sisprot-icon class="h-4 w-4 text-blue-600" />
                Ir para Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 px-4 py-2 rounded-xl transition-colors shadow-sm">
                <x-sisprot-icon class="h-4 w-4 text-slate-500" />
                Acesso Restrito
            </a>
        @endauth
    </div>

    <!-- Header / Branding -->
    <div class="mb-8 text-center w-full max-w-4xl mt-12 sm:mt-0">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600 text-white mb-4 shadow-lg shadow-blue-600/30">
            <x-sisprot-icon class="h-8 w-8" />
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">SisProt</h1>
        <p class="text-slate-500 mt-2 font-medium">Controle institucional de protocolos</p>
    </div>

    <!-- Main Container / Search Card -->
    <main class="w-full max-w-4xl bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 hover:shadow-md transition-shadow">

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Consulta Pública</h2>
                <p class="text-sm text-slate-500 mt-1">Acompanhe o status e a tramitação dos seus processos pelo CPF.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 uppercase tracking-wider self-start sm:self-auto">
                Portal do Cidadão
            </span>
        </div>

        <!-- FormulÃ¡rio de Busca -->
        <form method="post" action="{{ route('consulta.buscar') }}" class="flex flex-col sm:flex-row gap-3 mt-8">
            @csrf

            <input type="hidden" name="modo" id="modo_consulta" value="{{ old('modo', $modo ?? 'cpf') }}">

            <div class="w-full sm:w-auto flex gap-2 items-center text-sm">
                <label style="display:flex; align-items:center; gap:6px;">
                    <input type="radio" name="modo_selector" value="cpf" {{ old('modo', $modo ?? 'cpf') === 'cpf' ? 'checked' : '' }} onclick="document.getElementById('modo_consulta').value='cpf'">
                    CPF
                </label>
                <label style="display:flex; align-items:center; gap:6px;">
                    <input type="radio" name="modo_selector" value="protocolo" {{ old('modo', $modo ?? 'cpf') === 'protocolo' ? 'checked' : '' }} onclick="document.getElementById('modo_consulta').value='protocolo'">
                    Protocolo
                </label>
            </div>

            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <x-sisprot-icon class="h-5 w-5 text-slate-400" />
                </div>
                <input
                    type="text"
                    name="cpf"
                    value="{{ old('cpf', $cpf ?? '') }}"
                    placeholder="Digite seu CPF (somente nÃºmeros)"
                    autofocus
                    class="pl-10 w-full px-4 py-3 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white outline-none transition-all sm:text-sm"
                >
            </div>

            <div class="relative flex-grow">
                <input
                    type="text"
                    name="protocolo"
                    value="{{ old('protocolo', $protocolo ?? '') }}"
                    placeholder="Digite o protocolo (YYYY.MM.NNNN)"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white outline-none transition-all sm:text-sm"
                >
            </div>

            <button type="submit" class="flex-shrink-0 flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold py-3 px-8 rounded-xl transition-colors shadow-sm focus:ring-4 focus:ring-slate-800/20 outline-none">
                <x-sisprot-icon class="h-5 w-5" />
                Consultar
            </button>
        </form>

        <!-- Exibição de Erros -->
        @if ($errors->has('cpf') || $errors->has('protocolo'))
            <div class="mt-4 p-3 rounded-xl flex items-start gap-3 bg-red-50 text-red-800 border border-red-200 shadow-sm animate-pulse">
                <x-sisprot-icon class="h-5 w-5 flex-shrink-0 mt-0.5 text-red-600" />
                <p class="font-medium text-sm">{{ $errors->first('cpf') ?: $errors->first('protocolo') }}</p>
            </div>
        @endif

        <!-- Resultados da Consulta -->
        @if (!empty($consultado))
            <div class="mt-8 border-t border-slate-100 pt-6">
                @if ($processos->isEmpty())
                    <!-- Estado Vazio / Sem Resultados -->
                    <div class="text-center py-8 px-4 bg-slate-50 rounded-xl border border-slate-200 border-dashed">
                        <x-sisprot-icon class="h-12 w-12 text-slate-300 mx-auto mb-3" />
                        <h3 class="text-slate-800 font-semibold mb-1">Nenhum processo encontrado</h3>
                        <p class="text-slate-500 text-sm">Não localizamos nenhum protocolo vinculado ao CPF informado.</p>
                    </div>
                @else
                    <!-- Tabela de Resultados -->
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Resultados Encontrados</h3>
                    <div class="overflow-hidden rounded-xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-slate-600 whitespace-nowrap">
                                <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 font-semibold">Protocolo</th>
                                        <th scope="col" class="px-6 py-4 font-semibold">Assunto</th>
                                        <th scope="col" class="px-6 py-4 font-semibold">Status</th>
                                        <th scope="col" class="px-6 py-4 font-semibold">Data de abertura</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach ($processos as $processo)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <div class="font-mono text-xs font-semibold bg-slate-100 px-2 py-1 rounded border border-slate-200 text-slate-700 inline-block">
                                                    {{ $processo->numero_protocolo }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 font-medium text-slate-800">
                                                {{ $processo->assunto }}
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border
                                                    {{ strtolower($processo->status) === 'concluÃ­do' || strtolower($processo->status) === 'finalizado' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-blue-50 text-blue-700 border-blue-200' }}
                                                ">
                                                    {{ $processo->status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-500 text-xs">
                                                {{ $processo->created_at?->format('d/m/Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        @endif

    </main>

    <!-- Footer -->
    <div class="mt-8 text-center text-xs text-slate-400">
        <p>&copy; <?php echo date('Y'); ?> Departamento de Tecnologia e Informação</p>
        <p class="mt-1 opacity-50">Endpoint técnico de healthcheck: <a href="/health" class="underline hover:text-slate-500">/health</a></p>
    </div>

</body>
</html>


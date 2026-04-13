<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SisProt</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col items-center justify-center p-4">

    <!-- Header / Branding -->
    <div class="mb-8 text-center w-full max-w-md">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600 text-white mb-4 shadow-lg shadow-blue-600/30">
            <x-sisprot-icon class="h-8 w-8" />
        </div>
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">SisProt</h1>
        <p class="text-slate-500 mt-2 font-medium">Controle institucional de protocolos</p>
    </div>

    <!-- Main Container / Login Card -->
    <main class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 hover:shadow-md transition-shadow">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-800">Acesso Restrito</h2>
            <p class="text-sm text-slate-500 mt-1">Entre com seu email e senha.</p>
        </div>

        <form method="post" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-sisprot-icon class="h-5 w-5 text-slate-400" />
                    </div>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="pl-10 w-full px-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white outline-none transition-all sm:text-sm">
                </div>
            </div>

            <!-- Senha -->
            <div>
                <label for="senha" class="block text-sm font-medium text-slate-700 mb-1">Senha</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-sisprot-icon class="h-5 w-5 text-slate-400" />
                    </div>
                    <input id="senha" name="senha" type="password" required
                        class="pl-10 w-full px-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white outline-none transition-all sm:text-sm">
                </div>
            </div>

            <!-- Exibição de Erros do Laravel -->
            @if ($errors->any())
                <div class="mt-4 p-3 rounded-xl flex items-start gap-3 bg-red-50 text-red-800 border border-red-200 shadow-sm animate-pulse">
                    <x-sisprot-icon class="h-5 w-5 flex-shrink-0 mt-0.5 text-red-600" />
                    <p class="font-medium text-sm">{{ $errors->first() }}</p>
                </div>
            @endif

        <!-- Botão de Submit -->
            <button type="submit" class="mt-4 w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors shadow-sm focus:ring-4 focus:ring-blue-600/20 outline-none">
                <span>Entrar</span>
                <x-sisprot-icon class="h-4 w-4" />
            </button>
        </form>

        <!-- Links Extras -->
        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <a href="{{ route('senha.request.form') }}" class="inline-flex items-center justify-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors mb-4">
                Recuperar senha
            </a>
            <br>
            <a href="{{ route('consulta.form') }}" class="inline-flex items-center justify-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 transition-colors">
                <x-sisprot-icon class="h-4 w-4" />
                Voltar para consulta pública
            </a>
        </div>
    </main>

    <!-- Footer -->
    <p class="text-center text-xs text-slate-400 mt-8">
        &copy; <?php echo date('Y'); ?> Departamento de Tecnologia e Informação
    </p>

</body>
</html>


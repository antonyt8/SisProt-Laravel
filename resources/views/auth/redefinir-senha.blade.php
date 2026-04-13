<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redefinir senha - SisProt</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <main class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-slate-900">Redefinir senha</h1>
        <p class="text-sm text-slate-500 mt-2">Crie uma nova senha para sua conta.</p>

        @if ($errors->any())
            <div class="mt-4 p-3 rounded-xl bg-red-50 text-red-800 border border-red-200 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="post" action="{{ route('senha.reset.process') }}" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="senha" class="block text-sm font-medium text-slate-700 mb-1">Nova senha</label>
                <input id="senha" name="senha" type="password" required minlength="8"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white outline-none transition-all sm:text-sm">
                @error('senha')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="senha_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmar senha</label>
                <input id="senha_confirmation" name="senha_confirmation" type="password" required minlength="8"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white outline-none transition-all sm:text-sm">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors">
                Redefinir senha
            </button>
        </form>
    </main>
</body>
</html>

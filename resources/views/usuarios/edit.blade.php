<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar usuario - SisProt</title>
    <style>
        body { margin: 0; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: #f5f7fb; color: #111827; }
        .shell { max-width: 860px; margin: 30px auto; padding: 0 16px; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; }
        label { display: block; font-weight: 600; margin: 12px 0 6px; }
        input, select { width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; }
        .actions { margin-top: 18px; display: flex; gap: 10px; }
        button, a.button { padding: 10px 14px; border-radius: 8px; border: 1px solid #d1d5db; background: #fff; color: #111827; text-decoration: none; cursor: pointer; }
        .primary { background: #0b6bcb; border-color: #0b6bcb; color: #fff; }
        .error { color: #b91c1c; margin-top: 10px; }
    </style>
</head>
<body>
<div class="shell">
    <main class="box">
        <h1>Editar usuario</h1>

        <form method="post" action="{{ route('usuarios.update', $usuario) }}">
            @csrf
            @method('PUT')

            <label for="nome">Nome</label>
            <input id="nome" name="nome" value="{{ old('nome', $usuario->nome) }}" required>
            @error('nome')<div class="error">{{ $message }}</div>@enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $usuario->email) }}" required>
            @error('email')<div class="error">{{ $message }}</div>@enderror

            <label for="senha">Nova senha</label>
            <input id="senha" name="senha" type="password" placeholder="Deixe em branco para manter a atual">
            @error('senha')<div class="error">{{ $message }}</div>@enderror

            <label for="setor_id">Setor</label>
            <select id="setor_id" name="setor_id" required>
                @foreach ($setores as $setor)
                    <option value="{{ $setor->id }}" @selected(old('setor_id', $usuario->setor_id) == $setor->id)>{{ $setor->nome }}</option>
                @endforeach
            </select>
            @error('setor_id')<div class="error">{{ $message }}</div>@enderror

            <label for="perfil">Perfil</label>
            <select id="perfil" name="perfil" required>
                @foreach ($perfis as $perfil)
                    <option value="{{ $perfil }}" @selected(old('perfil', $usuario->perfil) === $perfil)>{{ ucfirst($perfil) }}</option>
                @endforeach
            </select>
            @error('perfil')<div class="error">{{ $message }}</div>@enderror

            <label style="margin-top:12px; display:flex; align-items:center; gap:8px; font-weight:500;">
                <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $usuario->ativo))>
                Usuario ativo
            </label>

            <div class="actions">
                <button class="primary" type="submit">Salvar</button>
                <a class="button" href="{{ route('usuarios.index') }}">Cancelar</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>

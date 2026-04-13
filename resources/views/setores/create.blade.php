<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo setor - SisProt</title>

    <style>
        :root {
            --primary: #0b6bcb;
            --primary-hover: #0958a8;
            --bg: #f1f5f9;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --error: #dc2626;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .shell {
            max-width: 600px;
            margin: 50px auto;
            padding: 0 16px;
        }

        .box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 26px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h1 {
            margin-bottom: 16px;
            font-size: 22px;
        }

        .hint {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 15px;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(11,107,203,0.15);
        }

        .actions {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        button {
            padding: 11px 18px;
            border-radius: 8px;
            border: none;
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        a.button {
            text-decoration: none;
            color: var(--muted);
            font-weight: 500;
        }

        a.button:hover {
            text-decoration: underline;
        }

        .error {
            color: var(--error);
            margin-top: 6px;
            font-size: 13px;
        }
    </style>
</head>

<body>
<div class="shell">
    <main class="box">
        <h1>Novo setor</h1>
        <p class="hint">Cadastre um novo setor que poderá receber processos no sistema.</p>

        <form method="post" action="{{ route('setores.store') }}">
            @csrf

            <label for="nome">Nome do setor</label>
            <input id="nome" name="nome" value="{{ old('nome') }}" required maxlength="100">
            @error('nome')<div class="error">{{ $message }}</div>@enderror

            <div class="actions">
                <button type="submit">Salvar</button>
                <a class="button" href="{{ route('setores.index') }}">Cancelar</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar processo - SisProt</title>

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

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .shell {
            max-width: 900px;
            margin: 40px auto;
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
            margin: 0 0 6px;
        }

        .meta {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .badge {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            margin-left: 6px;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 14px 0 6px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 15px;
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(11,107,203,0.15);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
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

        .top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
        }

        .back {
            font-size: 14px;
        }

        .back a {
            color: var(--primary);
            text-decoration: none;
        }

        .back a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="shell">
    <main class="box">

        <div class="top">
            <div>
                <h1>Editar processo</h1>
                <div class="meta">
                    Protocolo: <strong>{{ $processo->numero_protocolo }}</strong>
                    <span class="badge">{{ $processo->status }}</span>
                </div>
            </div>

            <div class="back">
                <a href="{{ route('processos.index') }}">← Voltar</a>
            </div>
        </div>

        <form method="post" action="{{ route('processos.update', $processo) }}">
            @csrf
            @method('PUT')

            <label for="interessado_nome">Nome do interessado</label>
            <input id="interessado_nome" name="interessado_nome" type="text"
                   value="{{ old('interessado_nome', $processo->interessado_nome) }}"
                   required maxlength="100">
            @error('interessado_nome')<div class="error">{{ $message }}</div>@enderror

            <label for="interessado_cpf">CPF</label>
            <input id="interessado_cpf" name="interessado_cpf" type="text"
                   value="{{ old('interessado_cpf', $processo->interessado_cpf) }}"
                   required maxlength="14" placeholder="000.000.000-00">
            @error('interessado_cpf')<div class="error">{{ $message }}</div>@enderror

            <label for="assunto">Assunto</label>
            <textarea id="assunto" name="assunto" required maxlength="255">{{ old('assunto', $processo->assunto) }}</textarea>
            @error('assunto')<div class="error">{{ $message }}</div>@enderror

            <label for="setor_atual_id">Setor atual</label>
            <select id="setor_atual_id" name="setor_atual_id" required>
                @foreach ($setores as $setor)
                    <option value="{{ $setor->id }}"
                        @selected((string) old('setor_atual_id', $processo->setor_atual_id) === (string) $setor->id)>
                        {{ $setor->nome }}
                    </option>
                @endforeach
            </select>
            @error('setor_atual_id')<div class="error">{{ $message }}</div>@enderror

            <div class="actions">
                <button type="submit">Salvar alterações</button>
                <a class="button" href="{{ route('processos.index') }}">Cancelar</a>
            </div>
        </form>

    </main>
</div>
</body>
</html>

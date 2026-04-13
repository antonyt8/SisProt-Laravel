<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Histórico do processo - SisProt</title>

    <style>
        :root {
            --primary: #0b6bcb;
            --bg: #f1f5f9;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
        }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .shell {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 16px;
        }

        .box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h1 {
            margin: 0 0 6px;
        }

        h2 {
            margin-top: 24px;
            font-size: 18px;
        }

        .meta {
            margin-top: 8px;
            color: var(--muted);
            line-height: 1.5;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            flex-wrap: wrap;
        }

        .status-box {
            margin-top: 12px;
            padding: 12px;
            border-radius: 10px;
            background: #eef6ff;
            border: 1px solid #dbeafe;
            font-size: 14px;
        }

        .status-box strong {
            color: var(--primary);
        }

        .timeline {
            position: relative;
            margin-top: 24px;
            padding-left: 20px;
            border-left: 2px solid var(--border);
        }

        .item {
            position: relative;
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid var(--border);
            transition: 0.2s;
        }

        .item:hover {
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }

        .item::before {
            content: "";
            position: absolute;
            left: -27px;
            top: 18px;
            width: 10px;
            height: 10px;
            background: var(--primary);
            border-radius: 50%;
        }

        .row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .muted {
            color: var(--muted);
            font-size: 13px;
        }

        .badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="shell">
    <main class="box">

        <div class="top">
            <div>
                <h1>Histórico do processo</h1>
                <div class="meta">
                    <strong>{{ $processo->numero_protocolo }}</strong><br>
                    {{ $processo->interessado_nome }}<br>
                    {{ $processo->assunto }}
                </div>
            </div>

            <div>
                <a href="{{ route('processos.index') }}">← Voltar</a>
            </div>
        </div>

        <div class="status-box">
            Status: <strong>{{ $processo->status }}</strong> |
            Setor atual: <strong>{{ $processo->setorAtual?->nome ?? '-' }}</strong>
        </div>

        <h2>Tramitações</h2>

        <div class="timeline">
            @forelse ($processo->tramitacoes as $tramitacao)
                <div class="item">

                    <div class="row">
                        <strong>{{ $tramitacao->data_hora?->format('d/m/Y H:i') }}</strong>
                        <span class="muted">Por {{ $tramitacao->usuario?->nome ?? '-' }}</span>
                    </div>

                    <p>
                        <span class="badge">{{ $tramitacao->origemSetor?->nome ?? '-' }}</span>
                        →
                        <span class="badge">{{ $tramitacao->destinoSetor?->nome ?? '-' }}</span>
                    </p>

                    <p>{{ $tramitacao->despacho }}</p>

                    <p class="muted">
                        IP: {{ $tramitacao->ip ?? '-' }} |
                        Navegador: {{ $tramitacao->user_agent ?? '-' }}
                    </p>
                </div>
            @empty
                <div class="item">Nenhuma tramitação registrada.</div>
            @endforelse
        </div>

    </main>
</div>
</body>
</html>

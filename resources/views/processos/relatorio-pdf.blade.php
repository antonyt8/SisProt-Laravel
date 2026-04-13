<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Relatorio de processos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { margin: 0 0 6px; }
        .muted { color: #6b7280; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Relatorio de processos</h1>
    <p class="muted">Gerado em {{ $geradoEm->format('d/m/Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>Protocolo</th>
                <th>Interessado</th>
                <th>CPF</th>
                <th>Assunto</th>
                <th>Status</th>
                <th>Setor</th>
                <th>Abertura</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($processos as $processo)
            <tr>
                <td>{{ $processo->numero_protocolo }}</td>
                <td>{{ $processo->interessado_nome }}</td>
                <td>{{ $processo->interessado_cpf }}</td>
                <td>{{ $processo->assunto }}</td>
                <td>{{ $processo->status }}</td>
                <td>{{ $processo->setorAtual?->nome ?? '-' }}</td>
                <td>{{ $processo->created_at?->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Nenhum processo encontrado para os filtros informados.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>

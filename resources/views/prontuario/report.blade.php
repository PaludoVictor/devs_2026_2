<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Relatório de Prontuários</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #212529; }
        h2 { margin-bottom: 4px; }
        .meta { color: #555; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; vertical-align: top; overflow-wrap: break-word; }
        th { background: #eee; }
        .texto { white-space: pre-wrap; }
    </style>
</head>
<body>
    <h2>PetShop Amigo Fiel — Relatório de Prontuários</h2>
    <p class="meta">Gerado em: {{ $date }} | Total de prontuários: {{ $dados->count() }}</p>
    <table>
        <thead>
            <tr>
                <th>Atendimento</th>
                <th>Pet</th>
                <th>Tutor</th>
                <th>Veterinário</th>
                <th>Sintomas</th>
                <th>Diagnóstico</th>
                <th>Prescrição</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dados as $item)
                <tr>
                    <td>#{{ $item->atendimento_id }}<br>{{ $item->atendimento->data_atendimento->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->atendimento->pet->nome }}</td>
                    <td>{{ $item->atendimento->pet->cliente->name ?? '-' }}</td>
                    <td>{{ $item->atendimento->veterinario->nome }}<br>{{ $item->atendimento->veterinario->crmv }}</td>
                    <td class="texto">{{ $item->sintomas }}</td>
                    <td class="texto">{{ $item->diagnostico }}</td>
                    <td class="texto">{{ $item->prescricao }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Nenhum prontuário encontrado para os filtros informados.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

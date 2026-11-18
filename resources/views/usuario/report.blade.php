<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #212529;
        }

        h2 {
            margin-bottom: 4px;
        }

        .meta {
            color: #6c757d;
            margin-bottom: 16px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #dee2e6;
            padding: 6px 8px;
            text-align: left;
        }

        thead th {
            background-color: #212529;
            color: #ffffff;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <h2>{{ $titulo }}</h2>
    <div class="meta">Gerado em: {{ $date }} | Total de registros: {{ $dados->count() }}</div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Tipo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dados as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->cpf ?? '-' }}</td>
                    <td>{{ $item->telefone ?? '-' }}</td>
                    <td>{{ ucfirst($item->tipo) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>

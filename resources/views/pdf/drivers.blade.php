<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ficha do Condutor - {{ $driver->first_name }}</title>
    <style>
        /* Estilo isolado que só o PDF usará */
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #007bff; pb: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .table th { background-color: #f8f9fa; color: #555; width: 30%; }
        .status-ativo { color: green; font-weight: bold; }
        .status-inativo { color: red; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 10px; text-align: right; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relatório de Condutor</h1>
        <p>ID do Sistema: #{{ $driver->id }}</p>
    </div>

    <table class="table">
        <tr><th>Primeiro Nome</th><td>{{ $driver->first_name }}</td></tr>
        <tr><th>Último Nome</th><td>{{ $driver->last_name }}</td></tr>
        <tr><th>E-mail</th><td>{{ $driver->email }}</td></tr>
        <tr><th>Nº Identificação</th><td>{{ $driver->id_number }}</td></tr>
        <tr><th>Carta de Condução</th><td>{{ $driver->license_number }}</td></tr>
        <tr><th>Data de Nascimento</th><td>{{ $driver->birth_date ? \Carbon\Carbon::parse($driver->birth_date)->format('d/m/Y') : '-' }}</td></tr>
        <tr><th>Cidade / Bairro</th><td>{{ $driver->city }} / {{ $driver->neighborhood }}</td></tr>
        <tr><th>Status</th>
            <td class="{{ $driver->status == 'Ativo' ? 'status-ativo' : 'status-inativo' }}">
                {{ $driver->status }}
            </td>
        </tr>
        <tr><th>Notas</th><td>{{ $driver->notes ?? 'Nenhuma observação.' }}</td></tr>
    </table>

    <div class="footer">
        Gerado automaticamente em {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
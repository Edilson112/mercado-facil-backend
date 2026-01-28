<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Despesas {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        th, td, p{
            font-size: 12px;
        }
        .div-centralizada {
            text-align: center; /* Centraliza o conteúdo horizontalmente */
            display: flex; /* Permite alinhamento vertical */
            justify-content: center; /* Centraliza o conteúdo verticalmente */
            align-items: center; /* Centraliza o conteúdo verticalmente */
            height: 100vh; /* Define a altura igual à altura da janela de visualização */
            margin-bottom: 45px;
        }
    </style>
</head>
<body>

<div class="div-centralizada">
    @if($tenant->logo)
        <img width="120" src="{{ public_path('storage/'.$tenant->logo) }}" />
    @endif
    <p>{{$tenant->address}}</p>
</div>
<p>Gerado aos: {{ date('d/m/Y', strtotime($date)) }}</p>
<p>Período: {{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</p>
<hr>
<p class="mt-2">TOTAL GASTO: {{ money_format2($items->sum('amount')) }} MT | Nr. de items: {{$items->count()}}</p>
<hr>
<table class="table table-bordered">
    <tr>
        <th>Conta</th>
        <th>Data</th>
        <th>Despesa</th>
        <th>Valor gasto (MT)</th>
        <th>Loja</th>
        <th>Descrição</th>
    </tr>
    @foreach($items as $item)
        <tr>
            <td>{{get_account_name($item->id, 'expense')}}</td>
            <td>{{ date_to_show($item->date) }}</td>
            <td>{{ $item->reference->name }}</td>
            <td>{{ money_format2($item->amount) }}</td>
            <td>{{ $item->store }}</td>
            <td>{{ $item->description }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>

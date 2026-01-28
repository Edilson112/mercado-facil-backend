<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Extracto_{{$account_name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
          integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        th, td, p {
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
        <img width="120" src="{{ public_path('storage/'.$tenant->logo) }}"/>
    @endif
    <p>{{$tenant->address}}</p>
</div>
<p>Gerado aos: {{ date('d/m/Y', strtotime($date)) }}</p>
<hr>
<p class="mt-2" style="font-weight: bold">CONTA: {{ $account_name }} | SALDO ACTUAL: {{ money_format2($balance) }} MT</p>
<hr>
<table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
       aria-describedby="user-list-page-info">
    <thead>
    <tr>
        <th class="p-1">Data</th>
        <th class="p-1">Operação</th>
        <th class="p-1">Valor(MT)</th>
        <th class="p-1">Saldo(MT)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($items as $item)
        <tr>
            <td class="p-1">{{date_to_show($item->date)}}</td>
            <td class="p-1">
                @if($item->from === "payment")
                    Pagamento
                @elseif($item->from === "expense")
                    Despesa
                @elseif($item->from === "loan")
                    Empréstimo
                @elseif($item->from === "user")
                    Adição
                @elseif($item->from === "account")
                    Transferência
                @endif
            </td>
            <td class="p-1">
                @if($item->type == "1")
                    <span style="color: #0b2e13"> + {{ money_format2($item->amount) }}</span>
                @else
                    <span style="color: red"> - {{ money_format2($item->amount) }}</span>
                @endif
            </td>
            <td class="p-1">{{money_format2($item->saldo)}}</td>
        </tr>
    @endforeach

    </tbody>
</table>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fluxo de caixa {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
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
<hr>
Entradas de crédito/empréstimos: {{money_format2($credit_loan_inflows)}} MT
<br> Saídas de crédito/empréstimos: {{money_format2($credit_loan_outflows)}} MT
<br> Entradas bancárias directas: {{money_format2($direct_bank_inflows)}} MT
<br> Saídas por despesas: {{money_format2($expense_outflows)}} MT
<br> Transferências bancárias diretas: {{money_format2($direct_bank_transfers)}} MT
<hr>
<hr>
<table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
       aria-describedby="user-list-page-info">
    <thead>
    <tr>
        <th>Resp.</th>
        <th>Data</th>
        <th>Conta</th>
        <th>Descrição</th>
        <th>Entrada</th>
        <th>Saída</th>
    </tr>
    </thead>
    <tbody>
    @if(!$items->isEmpty())
        @foreach($items as $item)
            <tr>
                <td>{{ $item->user->name }}</td>
                <td>{{ date_to_show($item->date) }}</td>
                <td>{{ $item->account?->name }}</td>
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

                <td>
                    @if($item->type == "1")
                        <span style="color: #0b2e13"> + {{ money_format2($item->amount) }}</span>
                    @endif

                    @if($item->from === "loan")
                        <span
                            style="color: #0b2e13"> + {{ money_format2($item->loan?->value_administrate_fee) }}</span>
                        <span style="font-size: 9px">Taxa adminstrativa</span>
                    @endif
                </td>
                <td>
                    @if($item->type == "0")
                        <span style="color: red"> - {{ money_format2($item->amount) }}</span>
                    @endif
                </td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="6">Não tem registos</td>
        </tr>
    @endif
    </tbody>
</table>

</body>
</html>

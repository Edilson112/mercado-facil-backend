<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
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

        .marca-agua {
            position: fixed;
            top: 27%;
            left: 20%;
            width: 60%;
            opacity: 0.1;
            z-index: -1;
        }
    </style>
</head>
<body>

<img src="{{ public_path('storage/'.$tenant->logo) }}" class="marca-agua">

<div class="company_data" style="display: inline-block; width: 49%; font-size: 12px">
    @if($tenant->logo)
        <img width="70" src="{{ public_path('storage/'.$tenant->logo) }}"/>
    @endif
    <br>
    <b>{{$tenant->name}}</b>

    <br>
    {{$tenant->address}}
    <br>
    Cell: {{$tenant->contact}} @if($tenant->alt_contact)| {{$tenant->alt_contact}}@endif
    @if($tenant->email)<br>E-Mail: {{$tenant->email}} @endif
    <br>
    NUIT: {{$tenant->nuit}}
</div>

<div class="client_data" style="display: inline-block; font-size: 12px; width: 49%; text-align: right; float: right">
    <span style="font-size: 14px; font-weight: bold">FACTURA</span>
    <br>
    <b>#{{sprintf("%04d", $tenant->no_loans)}}</b>
    <br>
    <br>

    @if($items)
        Para: <b>{{$items->borrower->name}}</b>
        <br>
        Cell: {{$items->borrower->contact}}
        <br>
        NUIT: {{$items->borrower->nuit}}
        <br>
        Nr. do cliente: {{ $items->borrower->formatted_code }}
    @endif
</div>

<hr>

<p>Gerado aos: {{ date('d/m/Y', strtotime($date)) }} </p>
{{--<span style="font-size: 10px; font-weight: bold">Data de pagamento: {{ date_to_show($date_pay) }}</span>--}}

<table class="table table-bordered">
    <tr>
        <th class="p-1">Código</th>
        <th class="p-1">Descrição</th>
        <th class="p-1">Valor (MT)</th>
    </tr>
    @php
        $total = 0; // Inicializa a variável de total
    @endphp
    @if(!empty($items))
        <tr>
            <td class="p-1">EMP-001</td>
            <td class="p-1">Valor do Empréstimo</td>
            <td class="p-1">{{ money_format2($items->loan_amount) }}</td>
        </tr>
        <tr>
            <td class="p-1">EMP-002</td>
            <td class="p-1">Juros total ({{$items->interest_rate}}%)</td>
            <td class="p-1">{{ money_format2($items->total_interest) }}</td>
        </tr>

        <tr>
            <td class="p-1" style="text-align: right; font-weight: bold" colspan="2">TOTAL A PAGAR</td>
            <td class="p-1" style="font-weight: bold">{{ money_format2($items->total_loan_amount) }} MT</td>
        </tr>

        <tr>
            <td class="p-1" style="text-align: right; font-weight: bold" colspan="2">DATE DE INÍCIO</td>
            <td class="p-1" style="font-weight: bold">{{ date_to_show($items->loan_date) }}</td>
        </tr>
        <tr>
            <td class="p-1" style="text-align: right; font-weight: bold" colspan="2">DATE DE FIM</td>
            <td class="p-1" style="font-weight: bold">{{ date_to_show($items->loan_end_date) }}</td>
        </tr>

    @endif
</table>

<br>
<hr>
<span style="font-size: 10px; font-weight: bold">Dados bancários para pagamento</span>

<table class="table table-bordered" style="width: 60%;">
    <tr>
        <th class="p-1">Banco</th>
        <th class="p-1">Titular</th>
        <th class="p-1">Nr. de conta</th>
        <th class="p-1">NIB</th>
    </tr>

    @foreach($accounts as $key=>$item)
        <tr>
            <td class="p-1">{{ $item->name }}</td>
            <td class="p-1">{{ $item->holder }}</td>
            <td class="p-1">{{ $item->account_number }}</td>
            <td class="p-1">{{ $item->nib }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>

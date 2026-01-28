<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Recibo {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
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
    <span style="font-size: 14px; font-weight: bold">RECIBO</span>
    <br>
    <b>#{{sprintf("%04d", $receipt_no)}}</b>
    <br>
    <br>

    @if($items)
        Para: <b>{{$items[0]->plan->loan->borrower->name}}</b>
        <br>
        Cell: {{$items[0]->plan->loan->borrower->contact}}
        <br>
        NUIT: {{$items[0]->plan->loan->borrower->nuit}}

        <br>
        Nr. do cliente: {{$items[0]->plan->loan->borrower->formatted_code}}

    @endif
</div>

<hr>

<p>Gerado aos: {{ date('d/m/Y', strtotime($date)) }} </p>
<span style="font-size: 10px; font-weight: bold">Data de pagamento: {{ date_to_show($date_pay) }}</span>

<table class="table table-bordered">
    <tr>
        <th class="p-1">#</th>
        <th class="p-1">Prestação da data</th>
        <th class="p-1">Amortização</th>
        <th class="p-1">Juros</th>
        <th class="p-1">Juros de mora</th>
        <th class="p-1">Sub total</th>
        {{--        <th class="p-1">Status</th>--}}
    </tr>
    @php
        $total = 0; // Inicializa a variável de total
    @endphp
    @if(!empty($items))
        @foreach($items as $key=>$item)
            <tr>
                <td class="p-1">{{$key+1}}</td>
                <td class="p-1">{{ date('d/m/Y', strtotime($item->plan->date)) }}</td>
                <td class="p-1">{{number_format($item->amortization, 2)}}</td>
                <td class="p-1">{{number_format($item->fees, 2)}}</td>
                <td class="p-1">{{number_format($item->penalty, 2)}}</td>
                <td class="p-1">{{number_format(($item->penalty + $item->amortization + $item->fees), 2)}}</td>
            </tr>
            @php
                $total += $item->amortization + $item->fees + $item->penalty; // Adiciona o valor de amortização ao total
            @endphp
        @endforeach
        <tr>
            {{--            <td class="p-1" colspan="4"></td>--}}
            <td class="p-1" style="text-align: right; font-weight: bold" colspan="5">TOTAL</td>
            <td class="p-1" style="font-weight: bold">{{number_format($total, 2)}} MT</td>
            {{--            <td class="p-1"></td>--}}
        </tr>
    @endif
</table>
</body>
</html>

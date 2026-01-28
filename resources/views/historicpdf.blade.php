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
    <span style="font-size: 14px; font-weight: bold">Dados do cliente</span>
    <br>

    @if($items)
        Para: <b>{{$loan->borrower->name}}</b>
        <br>
        Cell: {{$loan->borrower->contact}}
        <br>
        NUIT: {{$loan->borrower->nuit}}

        <br>
        Nr. do cliente: {{$loan->borrower->formatted_code}}
    @endif
</div>

<span style="font-size: 9px">Gerado aos: {{ date('d/m/Y', strtotime($date)) }}</span>
<hr>
<p> CAPITAL: {{money_format2($loan->loan_amount)}} MT | JUROS ({{ $loan->interest_rate }}
    %): {{ money_format2($loan->total_interest) }} MT
    | INÍCIO: {{ date('d/m/Y', strtotime($loan->loan_date)) }} |
    FIM: {{ date('d/m/Y', strtotime($loan->loan_end_date)) }}
</p>

<table class="table table-bordered">
    <tr>
        <th class="p-1">#</th>
        <th class="p-1">Data de pagamento</th>
        <th class="p-1">Amortização</th>
        <th class="p-1">Juros</th>
        <th class="p-1">Juros de mora</th>
        <th class="p-1">Valor a pagar</th>
        <th class="p-1">Valor pago</th>
        <th class="p-1">Estado</th>
        {{--        <th class="p-1">Status</th>--}}
    </tr>
    @php
        $total = 0; // Inicializa a variável de total
    @endphp
    @if(!empty($items))
        @foreach($items as $key=>$item)
            <tr>
                <td class="p-1">{{$key+1}}</td>
                <td class="p-1">{{ date('d/m/Y', strtotime($item->date)) }}</td>
                <td class="p-1">{{number_format($item->amortization, 2)}}</td>
                <td class="p-1">{{number_format($item->fees, 2)}}</td>
                <td class="p-1" style="color: red">{{number_format($item->penalty, 2)}}</td>
                <td class="p-1">{{number_format(($item->installment + $item->penalty - $item->amount_paid) , 2)}}</td>
                <td class="p-1" style="color: green">{{number_format(($item->amount_paid) , 2)}}</td>
                <td class="p-1">
                    @if($item->status === 0)
                        <span class="badge iq-bg-primary" style="color: red">Não pago</span>
                    @endif

                    @if($item->status === 1)
                        <span class="badge" style="color: #1c7430">Pago</span>
                    @endif

                    @if($item->status === 3)
                        <span class="badge" style="color: #1565d3">Capitalizado</span>
                    @endif

                    @if($item->status === 2)
                        <span class="badge iq-bg-warning" style="color: yellow">Pago parcialmente</span>
                    @endif
                </td>

            </tr>
            @if($item->status !== 3)
                @php
                    $total += $item->amortization + $item->fees + $item->penalty - $item->amount_paid; // Adiciona o valor de amortização ao total
                @endphp
            @endif
        @endforeach
        <tr>
            <td class="p-1" colspan="7" style="text-align: right; font-weight: bold">DÍVIDA TOTAL</td>
            <td class="p-1" style="font-weight: bold">{{number_format($total, 2)}} MT</td>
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

<br>
<hr>
<span style="font-size: 10px; font-weight: bold">Observações</span>

<table class="table table-bordered">
    <tr>
        <th class="p-1">#</th>
        <th class="p-1">Data da observação</th>
        <th class="p-1">Observação</th>
    </tr>
    @foreach($loan->observations->sortByDesc('created_at') as $key=>$item)
        <tr>
            <td class="p-1">{{$key+1}}</td>
            <td class="p-1">
                @if($item->date)
                    {{ date('d/m/Y', strtotime($item->date)) }}
                @else
                    --
                @endif
            </td>
            <td class="p-1">{{$item->message}}</td>
        </tr>
    @endforeach
</table>
</body>
</html>

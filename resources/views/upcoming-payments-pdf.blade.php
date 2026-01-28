<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pagamentos Esperados {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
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

<div class="div-centralizada">
    @if($tenant->logo)
        <img width="120" src="{{ public_path('storage/'.$tenant->logo) }}" />
    @endif
    <p>{{$tenant->address}}</p>
</div>
<p>Gerado aos: {{ date('d/m/Y', strtotime($date)) }}</p>
<p>Período: {{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</p>

<table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
       aria-describedby="user-list-page-info">
    <thead>
    <tr>
        <th class="p-1">Responsável</th>
        <th class="p-1">Mutuário</th>
        <th class="p-1">Cantacto</th>
        <th class="p-1">Capital <span style="font-size: 8px">(MT)</span></th>
        <th class="p-1">Juros <span style="font-size: 8px">(MT)</span></th>
        <th class="p-1">Juros de mora <span style="font-size: 8px">(MT)</span></th>
        <th class="p-1">Data de pagamento</th>
        <th class="p-1">Dias em atraso</th>
        <th class="p-1">Total <span style="font-size: 8px">(MT)</span></th>
        <th class="p-1">Pago <span style="font-size: 8px">(MT)</span></th>
        <th class="p-1">Por pagar <span style="font-size: 8px">(MT)</span></th>
        {{--                            <th class="p-1">Dívida total</th>--}}
    </tr>
    </thead>
    <tbody>
    @php
        $total_amortization = 0;
        $total_fees = 0;
        $total_penalty = 0;

        //valores do payment
        $payment_amortization = 0;
        $payment_penalty = 0;
        $payment_fees = 0;
    @endphp

    @if(!$items->isEmpty())
        @foreach($items as $item)
            <tr>
                <td class="p-1">{{ $item->loan->borrower->user?->name ?? '--' }}</td>
                <td class="p-1">{{ $item->loan->borrower->name }}</td>
                <td class="p-1">{{ $item->loan->borrower->contact }}</td>
                <td class="p-1">{{ money_format2($item->amortization) }}</td>
                <td class="p-1">{{ money_format2($item->fees) }}</td>
                <td class="p-1">{{ money_format2($item->penalty)}}</td>
                <td class="p-1">{{ date_to_show($item->date) }}</td>
                <td class="p-1">{{ $item->days_delay }}</td>
                <td class="p-1">{{ money_format2($item->installment + $item->penalty) }}</td>
                <td class="p-1">{{ money_format2($item->amount_paid) }}</td>
                <td class="p-1">{{ money_format2(($item->installment + $item->penalty) - $item->amount_paid) }}</td>
            </tr>
            @php
                $total_amortization += $item->amortization;
                $total_fees += $item->fees;
                $total_penalty += $item->penalty;
            @endphp

            @php
                foreach ($item->payments as $payment) {
                    $payment_amortization += $payment->amortization;
                    $payment_penalty += $payment->penalty;
                    $payment_fees += $payment->fees;
                }
            @endphp
        @endforeach
    @else
        <tr>
            <td colspan="3">Não tem registos</td>
        </tr>
    @endif
    </tbody>
</table>
<p>VALORES ESPERADOS ENTRE: {{ date('d/m/Y', strtotime($start_date)) }} - {{ date('d/m/Y', strtotime($end_date)) }}</p>

<table id="user-list-table" class="table table-striped table-bordered" role="grid"
       aria-describedby="user-list-page-info">
    <thead>
    <tr>
        <th class="p-1">Capital</th>
        <th class="p-1">Juros</th>
        <th class="p-1">Juros de mora</th>
        <th class="p-1">Valor total</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td class="p-1">
            TOTAL: {{ number_format($total_amortization, 2) }} MT
            <br> Reembolsado: {{ number_format($payment_amortization, 2) }} MT
            <br> Valor por receber: {{ number_format(($total_amortization - $payment_amortization), 2) }} MT
        </td>
        <td class="p-1">
            TOTAL: {{ number_format($total_fees, 2) }} MT
            <br> Pago: {{ number_format($payment_fees, 2) }} MT
            <br> Valor por receber: {{ number_format(($total_fees - $payment_fees), 2) }} MT
        </td>
        <td class="p-1">
            TOTAL: {{ number_format($total_penalty, 2) }} MT
            <br> Pago: {{ number_format($payment_penalty, 2) }} MT
            <br> Valor por receber: {{ number_format(($total_penalty - $payment_penalty), 2) }} MT
        </td>
        <td class="p-1">
            TOTAL: {{ number_format(($total_amortization + $total_fees + $total_penalty), 2) }} MT
            <br> Pago: {{ number_format(($payment_amortization + $payment_fees + $payment_penalty), 2) }} MT
            <br> Valor por receber: {{ number_format(($total_amortization + $total_fees + $total_penalty) - ($payment_amortization + $payment_fees + $payment_penalty), 2) }} MT
        </td>
    </tr>
    </tbody>
</table>

</body>
</html>

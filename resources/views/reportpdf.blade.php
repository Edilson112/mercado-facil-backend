<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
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

<table class="table table-bordered">
    <tr>
        <th>Responsável</th>
        <th>Mutuário</th>
        <th>Capital</th>
        <th>Juros</th>
        <th>Juros de <br> mora</th>
        <th>Valor em <br> dívida</th>
        <th>Valor <br> pago</th>
        <th>Datas</th>
    </tr>
    @foreach($items as $item)
        <tr>

            <td>{{ $item->borrower->user?->name ?? '--' }}</td>
            <td>{{ $item->borrower->name }}</td>
            <td>{{ number_format($item->loan_amount, 2) }} MT</td>
            <td>{{ $item->interest_rate }}% <br> {{ number_format($item->total_interest, 2) }}
                MT
            </td>
            <td>{{ number_format(penalty_by_loan($item->id ), 2) }} MT</td>
            <td>{{ number_format(total_debt($item->id, $item->total_loan_amount), 2) }} MT</td>
            <td>{{ number_format(amount_paid($item->id), 2) }} MT</td>
            <td>Iní.: {{ date('d/m/y', strtotime($item->loan_date)) }} <br>
                Fim: {{ date('d/m/y', strtotime($item->loan_end_date)) }}</td>
        </tr>
    @endforeach
</table>
<table class="table table-bordered">
    <tr>
        <th>Capital</th>
        <th>Juros</th>
        <th>Juros de mora</th>
        <th>Valor total</th>
    </tr>
    <tr>
        <td>
            Disponibilizado: {{ number_format(total_disbursed($start_date, $end_date), 2) }} MT
            <br> Reembolsado: {{ number_format(total_refunded($start_date, $end_date), 2) }} MT
            <br> Em divida: {{ number_format(total_in_debt($start_date, $end_date), 2) }} MT
        </td>
        <td>
            Total: {{ number_format(total_interest($start_date, $end_date), 2) }} MT
            <br> Pago: {{ number_format(total_interest_refunded($start_date, $end_date), 2) }} MT
            <br> Em divida: {{ number_format(total_interest_in_debt($start_date, $end_date), 2) }} MT
        </td>
        <td>
            Total: {{ number_format(total_penalty($start_date, $end_date), 2) }} MT
            <br> Pago: {{ number_format(total_penalty_refunded($start_date, $end_date), 2) }} MT
            <br> Em divida: {{ number_format(total_penalty_in_debt($start_date, $end_date), 2) }} MT
        </td>
        <td>
            Total: {{ number_format(total_period($start_date, $end_date), 2) }} MT
            <br> Pago: {{ number_format(total_period_refunded($start_date, $end_date), 2) }} MT
            <br> Em divida: {{ number_format(total_period_in_debt($start_date, $end_date), 2) }} MT
        </td>
    </tr>
</table>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pagamentos {{$tenant->name}} - {{ date('d/m/Y', strtotime($date)) }}</title>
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
<p class="mt-2">TOTAL PAGO: {{ money_format2($grandOverallTotal) }} MT</p>
<hr>
<table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid"
       aria-describedby="user-list-page-info">
    <thead>
    <tr>
        <th style="font-size: 9px">Responsável</th>
        <th>Método de pag.</th>
        <th>Mutuário</th>
        <th>Contacto</th>
        <th>Valor pago</th>
        <th>Data de pag.</th>
    </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
            @php
                $payment = \App\Models\Payment::where('receipt_no', $item->receipt_no)->first();
            @endphp
            <tr>
                <td style="font-size: 9px">{{ $payment->plan->loan->borrower->user?->name ?? '--' }}</td>
                <td>{{get_account_name($item->receipt_no, 'payment')}}</td>

                <td>{{ $payment->plan->loan->borrower->name }}</td>
                <td>{{ $payment->plan->loan->borrower->contact }}</td>
                <td>{{ money_format2($item->total_penalty+$item->total_amortization+$item->total_fees) }}</td>
                <td>{{ date_to_show($item->date) }}</td>
            </tr>
        @endforeach

    </tbody>
</table>

</body>
</html>

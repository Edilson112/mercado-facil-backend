<!DOCTYPE html>
<html>
<head>
    <title>Contracto - {{ $name }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        body, div, span, p {
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 14px !important;
            color: black !important;
            line-height: 1.2 !important;
            text-align: justify;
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

{!! $agreement !!}
</body>
</html>

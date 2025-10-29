<!DOCTYPE html>
<html>
<head>
    <title>Reporte Mensual de Ventas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Reporte de Ventas - {{ $mes }}</h1>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Total Ventas</th>
                <th>Total Ganancias</th>
            </tr>
        </thead>
        <tbody>
            @foreach($diasDelMes as $dia)
                <tr>
                    <td>{{ $dia['fecha'] }}</td>
                    <td>${{ number_format($dia['total_venta'] ) }} COP</td>
                    <td>${{ number_format($dia['total_venta2'] ) }} COP</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

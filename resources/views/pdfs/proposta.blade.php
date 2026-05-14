<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
            color: #111;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .box {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        table th {
            background: #f3f4f6;
        }

        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>Proposta #{{ $proposta->numero }}</h1>

    <div class="box">
        <strong>Cliente:</strong>
        {{ $proposta->cliente?->nome }}
    </div>

    <div class="box">
        <strong>Data:</strong>
        {{ $proposta->data }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Descrição</th>
                <th>Qtd</th>
                <th>Preço</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

            @foreach($proposta->linhas as $linha)
                <tr>
                    <td>{{ $linha->descricao }}</td>
                    <td>{{ $linha->quantidade }}</td>
                    <td>{{ number_format($linha->preco_unitario, 2, ',', '.') }}€</td>
                    <td>
                        {{ number_format($linha->quantidade * $linha->preco_unitario, 2, ',', '.') }}€
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>

    <div class="total">
        Total:
        {{ number_format($proposta->total, 2, ',', '.') }}€
    </div>

</body>
</html>

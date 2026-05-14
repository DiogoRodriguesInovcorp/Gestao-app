<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; color: #111; }
        h1 { font-size: 24px; margin-bottom: 20px; }
        .box { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f3f4f6; }
        .total { text-align: right; margin-top: 20px; font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>

<h1>Encomenda #{{ $encomenda->numero }}</h1>

<div class="box">
    <strong>Cliente:</strong> {{ $encomenda->cliente?->nome }}
</div>

<div class="box">
    <strong>Data:</strong> {{ $encomenda->data }}
</div>

<div class="box">
    <strong>Estado:</strong> {{ $encomenda->estado }}
</div>

<table>
    <thead>
        <tr>
            <th>Artigo</th>
            <th>Qtd</th>
            <th>Preço</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        @php $total = 0; @endphp

        @foreach($encomenda->linhas as $linha)
            @php
                $subtotal = $linha->quantidade * $linha->preco;
                $total += $subtotal;
            @endphp

            <tr>
                <td>{{ $linha->artigo?->nome }}</td>
                <td>{{ $linha->quantidade }}</td>
                <td>{{ number_format($linha->preco, 2, ',', '.') }}€</td>
                <td>{{ number_format($subtotal, 2, ',', '.') }}€</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="total">
    Total: {{ number_format($total, 2, ',', '.') }}€
</div>

</body>
</html>

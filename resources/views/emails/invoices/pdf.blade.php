<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
        }
        .client-info, .invoice-info {
            margin-bottom: 15px;
        }
        .client-info p, .invoice-info p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            text-align: right;
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Invoice {{ $invoice->number }}</h1>
    </div>

    <div class="client-info">
        <strong>Client:</strong> {{ $invoice->client->name }}<br>
        <strong>Email:</strong> {{ $invoice->client->email }}<br>
        <strong>Company:</strong> {{ $invoice->client->company ?? '-' }}
    </div>

    <div class="invoice-info">
        <strong>Invoice Date:</strong> {{ $invoice->date->format('Y-m-d') }}<br>
        <strong>Status:</strong> {{ ucfirst($invoice->status) }}
    </div>

    @if($invoice->items && $invoice->items->count())
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->description }}</td>
                <td>{{ $item->quantity }}</td>
                <td>€{{ number_format($item->unit_price, 2) }}</td>
                <td>€{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="total">
        Total Amount: €{{ number_format($invoice->amount, 2) }}
    </div>
</body>
</html>

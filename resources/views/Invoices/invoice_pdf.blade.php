<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Rechnung {{ $invoice->number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12pt;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .page {
            width: 210mm;
            padding-left: 9mm;   /* reduced 40% */
            padding-right: 9mm;  /* reduced 40% */
            padding-top: 15mm;
            padding-bottom: 20mm;
            box-sizing: border-box;
            position: relative;
        }
        .company-info {
            font-weight: bold;
            margin-bottom: 22px; /* extra spacing below company line */
        }
        .client-info {
            font-size: 11pt;
            margin-bottom: 15px;
        }
        .client-info strong {
            font-size: 13pt;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 10pt;
        }
        .info-table td {
            padding: 2px 5px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.items th,
        table.items td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        table.items th {
            background: #f2f2f2;
        }
        .totals {
            border-collapse: collapse;
            margin-left: auto; /* align to right */
            margin-top: 10px;
        }
        .totals td {
            padding: 4px;
            text-align: right;
        }
        .totals .total {
            font-weight: bold;
            font-size: 14pt;
        }
        .invoice-number,
        .client-info strong {
            font-size: 14pt;
        }
        .signature {
            margin-top: 50px;
        }
        a.website-link {
            color: #e3083e;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- Company info --}}
    <div class="company-info">
        <strong>Digital Media X Asmir Dzebo</strong> | Im Wiblinger Hart 16 | 89079 Ulm
    </div>

    {{-- Client info --}}
    <div class="client-info">
        <strong>{{ $client['name'] }}</strong><br>
        {{ $client['street'] ?? 'Musterstraße' }} {{ $client['house_number'] ?? '1' }}<br>
        {{ $client['zip'] ?? '89073' }} {{ $client['city'] ?? 'Ulm' }}<br>
        {{ $client['region'] ?? '' }}<br>
        {{ $client['phone'] ?? '+49 123 456 789' }}<br>
        {{ $client['email'] ?? 'info@digitalmediax.de' }}
    </div>

    {{-- Info row --}}
    <table class="info-table">
        <tr>
            <td>
                <strong>Kundennummer:</strong><br>
                {{ $client['client_id'] ?? '123456' }}
            </td>
            <td>
                <strong>Liefer-/Leistungsdatum:</strong><br>
                {{ $invoice->date->format('d.m.Y') }}
            </td>
            <td>
                <strong>Rechnungsdatum:</strong><br>
                {{ $invoice->date->format('d.m.Y') }}
            </td>
        </tr>
    </table>

    {{-- Invoice number --}}
    <p class="invoice-number"><strong>Rechnung Nr. {{ $invoice->number }}</strong></p>

    {{-- Intro text --}}
    <p>
        Wir bedanken uns für die gute Zusammenarbeit und stellen Ihnen vereinbarungsgemäß folgende
        Lieferungen und Leistungen in Rechnung:
    </p>

    {{-- Items table --}}
    <table class="items">
        <thead>
        <tr>
            <th>Pos.</th>
            <th>Bezeichnung</th>
            <th>Menge</th>
            <th>Einzel (€)</th>
            <th>Gesamt (€)</th>
        </tr>
        </thead>
        <tbody>
        @php $total = 0; @endphp
        @foreach($items as $index => $item)
            @php $lineTotal = ($item['qty'] ?? 0) * ($item['price'] ?? 0); $total += $lineTotal; @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['description'] }}</td>
                <td>{{ $item['qty'] }}</td>
                <td>{{ number_format($item['price'],2,',','.') }}</td>
                <td>{{ number_format($lineTotal,2,',','.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    @php
        $vatRate = 0.0; // §19 UStG: no VAT
        $vatAmount = $total * $vatRate;
        $grandTotal = $total + $vatAmount;
    @endphp
    <table class="totals">
        <tr>
            <td>Summe Netto:</td>
            <td>{{ number_format($total,2,',','.') }} €</td>
        </tr>
        <tr>
            <td>Umsatzsteuer ({{ $vatRate*100 }}%):</td>
            <td>{{ number_format($vatAmount,2,',','.') }} €</td>
        </tr>
        <tr>
            <td class="total">Rechnungsbetrag:</td>
            <td class="total">{{ number_format($grandTotal,2,',','.') }} €</td>
        </tr>
    </table>

    <p>
        Gemäß §19 UStG ist im Rechnungsbetrag keine Umsatzsteuer enthalten. Zahlung innerhalb von 15
        Tagen ab Rechnungseingang ohne Abzüge an die unten angegebene Bankverbindung.
    </p>

    <div class="signature">
        Mit freundlichen Grüßen,<br><br>
        Asmir Dzebo
    </div>

    <p style="margin-top:20px;">
        Bitte besuchen Sie unsere Website, um sich über unsere Produkte und Services zu informieren:
        <a href="https://digitalmediax.de" class="website-link" target="_blank">digitalmediax.de</a>
    </p>

</div>
</body>
</html>

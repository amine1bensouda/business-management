<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Devis {{ $quote->quote_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .company-info h1 {
            margin: 0;
            color: #333;
        }
        .quote-info {
            text-align: right;
        }
        .quote-info h2 {
            margin: 0;
            color: #333;
        }
        .client-info {
            margin-bottom: 30px;
        }
        .client-info h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            font-size: 14px;
        }
        .notes {
            margin-top: 30px;
        }
        .notes h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h1>Business Management</h1>
            <p>123 Rue de la Paix<br>
            75001 Paris, France<br>
            Tél: 01 23 45 67 89<br>
            Email: contact@business.com</p>
        </div>
        <div class="quote-info">
            <h2>DEVIS</h2>
            <p><strong>N° {{ $quote->quote_number }}</strong></p>
            <p>Date: {{ $quote->quote_date->format('d/m/Y') }}</p>
            <p>Validité: {{ $quote->validity_date->format('d/m/Y') }}</p>
            <p>Statut: {{ ucfirst($quote->status) }}</p>
        </div>
    </div>

    <div class="client-info">
        <h3>Client</h3>
        <p><strong>{{ $quote->client->name }}</strong></p>
        @if($quote->client->address)
        <p>{{ $quote->client->address }}</p>
        @endif
        @if($quote->client->city)
        <p>{{ $quote->client->postal_code }} {{ $quote->client->city }}</p>
        @endif
        @if($quote->client->email)
        <p>Email: {{ $quote->client->email }}</p>
        @endif
        @if($quote->client->phone)
        <p>Tél: {{ $quote->client->phone }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Description</th>
                <th class="text-right">Quantité</th>
                <th class="text-right">Prix unitaire</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quote->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->product->description }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->unit_price, 2) }} MAD</td>
                <td class="text-right">{{ number_format($item->total, 2) }} MAD</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <table style="width: 300px; margin-left: auto;">
            <tr>
                <td>Sous-total HT:</td>
                <td class="text-right">{{ number_format($quote->subtotal, 2) }} MAD</td>
            </tr>
            <tr>
                <td>TVA:</td>
                <td class="text-right">{{ number_format($quote->vat_amount, 2) }} MAD</td>
            </tr>
            <tr class="total-row">
                <td>Total TTC:</td>
                <td class="text-right">{{ number_format($quote->total, 2) }} MAD</td>
            </tr>
        </table>
    </div>

    @if($quote->notes)
    <div class="notes">
        <h3>Notes</h3>
        <p>{{ $quote->notes }}</p>
    </div>
    @endif

    @if($quote->terms)
    <div class="notes">
        <h3>Conditions</h3>
        <p>{{ $quote->terms }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Merci pour votre confiance</p>
    </div>
</body>
</html>









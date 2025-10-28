<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .company-info h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        .invoice-info {
            text-align: right;
        }
        .invoice-info h2 {
            color: #007bff;
            margin: 0;
            font-size: 18px;
        }
        .client-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .client-info h3 {
            margin: 0 0 10px 0;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        .total-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 5px;
        }
        .total-label {
            width: 150px;
            text-align: right;
            padding-right: 10px;
        }
        .total-value {
            width: 100px;
            text-align: right;
            font-weight: bold;
        }
        .grand-total {
            border-top: 2px solid #007bff;
            padding-top: 10px;
            font-size: 16px;
            color: #007bff;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status.draft { background-color: #6c757d; color: #fff; }
        .status.sent { background-color: #17a2b8; color: #fff; }
        .status.paid { background-color: #28a745; color: #fff; }
        .status.overdue { background-color: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h1>Votre Entreprise</h1>
            <p>Adresse de l'entreprise</p>
            <p>Téléphone: +212 5XX XXX XXX</p>
            <p>Email: contact@entreprise.ma</p>
        </div>
        <div class="invoice-info">
            <h2>FACTURE</h2>
            <p><strong>N° {{ $invoice->invoice_number }}</strong></p>
            <p>Date: {{ $invoice->invoice_date ? $invoice->invoice_date->format('d/m/Y') : 'N/A' }}</p>
            <p>Échéance: {{ $invoice->due_date ? $invoice->due_date->format('d/m/Y') : 'N/A' }}</p>
            <p>
                <span class="status {{ $invoice->status }}">
                    @switch($invoice->status)
                        @case('draft') Brouillon @break
                        @case('sent') Envoyée @break
                        @case('paid') Payée @break
                        @case('overdue') En retard @break
                        @default {{ ucfirst($invoice->status) }}
                    @endswitch
                </span>
            </p>
        </div>
    </div>

    <div class="client-info">
        <h3>Facturé à:</h3>
        <p><strong>{{ $invoice->client->name ?? 'N/A' }}</strong></p>
        <p>{{ $invoice->client->email ?? 'N/A' }}</p>
        <p>{{ $invoice->client->phone ?? 'N/A' }}</p>
        <p>{{ $invoice->client->address ?? 'N/A' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @if($invoice->items && $invoice->items->count() > 0)
                @foreach($invoice->items as $item)
                    <tr>
                        <td>{{ $item->description ?? 'Produit' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="amount">{{ number_format($item->unit_price, 2, ',', ' ') }} MAD</td>
                        <td class="amount">{{ number_format($item->total_price, 2, ',', ' ') }} MAD</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" style="text-align: center; font-style: italic;">Aucun article</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <div class="total-label">Sous-total:</div>
            <div class="total-value">{{ number_format($invoice->subtotal, 2, ',', ' ') }} MAD</div>
        </div>
        <div class="total-row">
            <div class="total-label">TVA:</div>
            <div class="total-value">{{ number_format($invoice->vat_amount, 2, ',', ' ') }} MAD</div>
        </div>
        <div class="total-row grand-total">
            <div class="total-label">TOTAL:</div>
            <div class="total-value">{{ number_format($invoice->total, 2, ',', ' ') }} MAD</div>
        </div>
        @if($invoice->paid_amount > 0)
        <div class="total-row">
            <div class="total-label">Payé:</div>
            <div class="total-value">{{ number_format($invoice->paid_amount, 2, ',', ' ') }} MAD</div>
        </div>
        <div class="total-row">
            <div class="total-label">Reste dû:</div>
            <div class="total-value">{{ number_format($invoice->total - $invoice->paid_amount, 2, ',', ' ') }} MAD</div>
        </div>
        @endif
    </div>

    @if($invoice->notes)
        <div style="margin-top: 20px;">
            <h4>Notes:</h4>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Merci pour votre confiance!</p>
        <p>Document généré le {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>




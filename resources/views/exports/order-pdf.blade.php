<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Commande {{ $order->order_number }}</title>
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
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .company-info {
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
        .order-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .order-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .client-info, .order-meta {
            width: 48%;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .items-table .text-right {
            text-align: right;
        }
        .totals {
            width: 100%;
            margin-top: 20px;
        }
        .totals td {
            padding: 5px 0;
        }
        .totals .label {
            font-weight: bold;
            text-align: right;
            padding-right: 10px;
        }
        .totals .amount {
            text-align: right;
            font-weight: bold;
        }
        .total-row {
            border-top: 2px solid #333;
            font-size: 14px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status.pending { background-color: #ffc107; color: #000; }
        .status.in_progress { background-color: #17a2b8; color: #fff; }
        .status.completed { background-color: #28a745; color: #fff; }
        .status.cancelled { background-color: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <div class="company-name">{{ config('app.name', 'Mon Entreprise') }}</div>
            <div>{{ config('app.address', 'Adresse de l\'entreprise') }}</div>
            <div>Tél: {{ config('app.phone', 'Téléphone') }} | Email: {{ config('app.email', 'email@entreprise.com') }}</div>
        </div>
    </div>

    <div class="order-info">
        <h2 style="margin: 0 0 15px 0; color: #2c3e50;">Commande {{ $order->order_number }}</h2>
        <div style="display: flex; justify-content: space-between;">
            <div>
                <strong>Date de commande:</strong> {{ $order->order_date->format('d/m/Y') }}<br>
                <strong>Date de livraison:</strong> {{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : 'Non définie' }}<br>
                <strong>Statut:</strong> 
                <span class="status {{ $order->status }}">
                    @switch($order->status)
                        @case('pending') En attente @break
                        @case('in_progress') En cours @break
                        @case('completed') Terminée @break
                        @case('cancelled') Annulée @break
                        @default {{ ucfirst($order->status) }}
                    @endswitch
                </span>
            </div>
            <div>
                <strong>Total:</strong> {{ money($order->total) }}
            </div>
        </div>
    </div>

    <div class="order-details">
        <div class="client-info">
            <div class="section-title">Informations Client</div>
            <strong>{{ $order->client->name }}</strong><br>
            @if($order->client->email)
                Email: {{ $order->client->email }}<br>
            @endif
            @if($order->client->phone)
                Téléphone: {{ $order->client->phone }}<br>
            @endif
            @if($order->client->address)
                Adresse: {{ $order->client->address }}
            @endif
        </div>

        <div class="order-meta">
            <div class="section-title">Détails de la Commande</div>
            <strong>N° Commande:</strong> {{ $order->order_number }}<br>
            <strong>Date:</strong> {{ $order->order_date->format('d/m/Y') }}<br>
            @if($order->delivery_date)
                <strong>Livraison prévue:</strong> {{ $order->delivery_date->format('d/m/Y') }}<br>
            @endif
            @if($order->shipping_address)
                <strong>Adresse de livraison:</strong><br>
                {{ $order->shipping_address }}
            @endif
        </div>
    </div>

    <div class="section-title">Articles Commandés</div>
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 10%;">#</th>
                <th style="width: 40%;">Produit</th>
                <th style="width: 15%;">Prix unitaire</th>
                <th style="width: 10%;">Quantité</th>
                <th style="width: 15%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->product->name }}</strong>
                        @if($item->product->description)
                            <br><small>{{ $item->product->description }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ money($item->unit_price) }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ money($item->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals" style="float: right; width: 300px;">
        <tr>
            <td class="label">Sous-total:</td>
            <td class="amount">{{ money($order->subtotal) }}</td>
        </tr>
        <tr>
            <td class="label">TVA ({{ number_format($order->vat_amount / $order->subtotal * 100, 1) }}%):</td>
            <td class="amount">{{ money($order->vat_amount) }}</td>
        </tr>
        <tr class="total-row">
            <td class="label">Total:</td>
            <td class="amount">{{ money($order->total) }}</td>
        </tr>
    </table>

    @if($order->notes)
        <div style="margin-top: 30px;">
            <div class="section-title">Notes</div>
            <div style="background-color: #f8f9fa; padding: 10px; border-radius: 5px;">
                {{ $order->notes }}
            </div>
        </div>
    @endif

    @if($order->deliveries->count() > 0)
        <div style="margin-top: 30px;">
            <div class="section-title">Livraisons Associées</div>
            @foreach($order->deliveries as $delivery)
                <div style="background-color: #f8f9fa; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
                    <strong>{{ $delivery->delivery_number }}</strong> - 
                    {{ $delivery->delivery_date ? $delivery->delivery_date->format('d/m/Y') : 'Date non définie' }} - 
                    <span class="status {{ $delivery->status }}">
                        @switch($delivery->status)
                            @case('pending') En attente @break
                            @case('in_progress') En cours @break
                            @case('delivered') Livrée @break
                            @case('cancelled') Annulée @break
                            @default {{ ucfirst($delivery->status) }}
                        @endswitch
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    @if($order->invoices->count() > 0)
        <div style="margin-top: 30px;">
            <div class="section-title">Factures Associées</div>
            @foreach($order->invoices as $invoice)
                <div style="background-color: #f8f9fa; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
                    <strong>{{ $invoice->invoice_number }}</strong> - 
                    {{ $invoice->invoice_date->format('d/m/Y') }} - 
                    <span class="status {{ $invoice->status }}">
                        @switch($invoice->status)
                            @case('draft') Brouillon @break
                            @case('sent') Envoyée @break
                            @case('paid') Payée @break
                            @case('overdue') En retard @break
                            @case('cancelled') Annulée @break
                            @default {{ ucfirst($invoice->status) }}
                        @endswitch
                    </span>
                    - {{ money($invoice->total) }}
                </div>
            @endforeach
        </div>
    @endif

    <div class="footer">
        <p>Commande générée le {{ now()->format('d/m/Y H:i') }}</p>
        <p>{{ config('app.name', 'Mon Entreprise') }} - {{ config('app.url', 'www.entreprise.com') }}</p>
    </div>
</body>
</html>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export des Livraisons - {{ date('d/m/Y') }}</title>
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
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            color: #007bff;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        .summary-label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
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
        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .status.pending { background-color: #ffc107; color: #000; }
        .status.in_transit { background-color: #17a2b8; color: #fff; }
        .status.out_for_delivery { background-color: #6f42c1; color: #fff; }
        .status.delivered { background-color: #28a745; color: #fff; }
        .status.failed { background-color: #dc3545; color: #fff; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Export des Livraisons</h1>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
        <p>Total : {{ $deliveries->count() }} livraisons</p>
    </div>

    @if($deliveries->count() > 0)
        <div class="summary">
            <h3>Résumé</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-value">{{ $deliveries->count() }}</div>
                    <div class="summary-label">Total Livraisons</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $deliveries->where('status', 'pending')->count() }}</div>
                    <div class="summary-label">En attente</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $deliveries->where('status', 'in_transit')->count() }}</div>
                    <div class="summary-label">En transit</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $deliveries->where('status', 'delivered')->count() }}</div>
                    <div class="summary-label">Livrées</div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Client</th>
                    <th>Commande</th>
                    <th>Date Livraison</th>
                    <th>Transporteur</th>
                    <th>Suivi</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveries as $delivery)
                    <tr>
                        <td><strong>{{ $delivery->delivery_number }}</strong></td>
                        <td>{{ $delivery->client->name ?? 'N/A' }}</td>
                        <td>{{ $delivery->order->order_number ?? 'N/A' }}</td>
                        <td>{{ $delivery->delivery_date ? $delivery->delivery_date->format('d/m/Y') : 'N/A' }}</td>
                        <td>{{ $delivery->carrier ?? 'N/A' }}</td>
                        <td>{{ $delivery->tracking_number ?? 'N/A' }}</td>
                        <td>
                            <span class="status {{ $delivery->status }}">
                                @switch($delivery->status)
                                    @case('pending') En attente @break
                                    @case('in_transit') En transit @break
                                    @case('out_for_delivery') En cours de livraison @break
                                    @case('delivered') Livrée @break
                                    @case('failed') Échouée @break
                                    @default {{ ucfirst($delivery->status) }}
                                @endswitch
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h3>Aucune livraison trouvée</h3>
            <p>Il n'y a actuellement aucune livraison à exporter.</p>
        </div>
    @endif

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion d'entreprise</p>
        <p>Page 1 - {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>




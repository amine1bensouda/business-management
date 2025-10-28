<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export des Devis - {{ date('d/m/Y') }}</title>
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
        .status.draft { background-color: #ffc107; color: #000; }
        .status.sent { background-color: #17a2b8; color: #fff; }
        .status.accepted { background-color: #28a745; color: #fff; }
        .status.rejected { background-color: #dc3545; color: #fff; }
        .amount {
            text-align: right;
            font-weight: bold;
        }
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
        <h1>Export des Devis</h1>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
        <p>Total : {{ $quotes->count() }} devis</p>
    </div>

    @if($quotes->count() > 0)
        <div class="summary">
            <h3>Résumé</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-value">{{ $quotes->count() }}</div>
                    <div class="summary-label">Total Devis</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $quotes->where('status', 'draft')->count() }}</div>
                    <div class="summary-label">Brouillons</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $quotes->where('status', 'sent')->count() }}</div>
                    <div class="summary-label">Envoyés</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $quotes->where('status', 'accepted')->count() }}</div>
                    <div class="summary-label">Acceptés</div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Validité</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotes as $quote)
                    <tr>
                        <td><strong>{{ $quote->quote_number }}</strong></td>
                        <td>{{ $quote->client->name ?? 'N/A' }}</td>
                        <td>{{ $quote->quote_date ? $quote->quote_date->format('d/m/Y') : 'N/A' }}</td>
                        <td>{{ $quote->validity_date ? $quote->validity_date->format('d/m/Y') : 'N/A' }}</td>
                        <td class="amount">{{ number_format($quote->total, 2, ',', ' ') }} MAD</td>
                        <td>
                            <span class="status {{ $quote->status }}">
                                @switch($quote->status)
                                    @case('draft') Brouillon @break
                                    @case('sent') Envoyé @break
                                    @case('accepted') Accepté @break
                                    @case('rejected') Rejeté @break
                                    @default {{ ucfirst($quote->status) }}
                                @endswitch
                            </span>
                        </td>
                        <td>{{ Str::limit($quote->notes, 50) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h3>Aucun devis trouvé</h3>
            <p>Il n'y a actuellement aucun devis à exporter.</p>
        </div>
    @endif

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion d'entreprise</p>
        <p>Page 1 - {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>




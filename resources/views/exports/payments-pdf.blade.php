<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Paiements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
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
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Liste des Paiements</h1>
        <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>Total: {{ $payments->count() }} paiement(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>N° Paiement</th>
                <th>Client</th>
                <th>Facture</th>
                <th>Montant</th>
                <th>Date</th>
                <th>Méthode</th>
                <th>Référence</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->payment_number }}</td>
                <td>{{ $payment->client->name }}</td>
                <td>{{ $payment->invoice ? $payment->invoice->invoice_number : 'N/A' }}</td>
                <td class="amount">{{ number_format($payment->amount, 2) }} MAD</td>
                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                <td>{{ $payment->reference ?? 'N/A' }}</td>
                <td>{{ $payment->notes ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Résumé</h3>
        <p><strong>Total des paiements:</strong> {{ number_format($payments->sum('amount'), 2) }} MAD</p>
        <p><strong>Moyenne par paiement:</strong> {{ number_format($payments->avg('amount'), 2) }} MAD</p>
        <p><strong>Nombre de clients:</strong> {{ $payments->pluck('client_id')->unique()->count() }}</p>
        
        <h4>Répartition par méthode de paiement:</h4>
        @php
            $paymentMethods = $payments->groupBy('payment_method');
        @endphp
        @foreach($paymentMethods as $method => $methodPayments)
        <p><strong>{{ ucfirst(str_replace('_', ' ', $method)) }}:</strong> 
           {{ $methodPayments->count() }} paiement(s) - 
           {{ number_format($methodPayments->sum('amount'), 2) }} MAD</p>
        @endforeach
    </div>

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion d'entreprise</p>
    </div>
</body>
</html>







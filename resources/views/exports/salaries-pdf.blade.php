<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Salaires</title>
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
        <h1>Liste des Salaires</h1>
        <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>Total: {{ $salaries->count() }} paiement(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Employé</th>
                <th>Montant</th>
                <th>Date de Paiement</th>
                <th>Méthode</th>
                <th>Référence</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salaries as $salary)
            <tr>
                <td>{{ $salary->id }}</td>
                <td>{{ $salary->employee->first_name }} {{ $salary->employee->last_name }}</td>
                <td class="amount">{{ number_format($salary->amount, 2) }} MAD</td>
                <td>{{ $salary->payment_date->format('d/m/Y') }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $salary->payment_method)) }}</td>
                <td>{{ $salary->reference ?? 'N/A' }}</td>
                <td>{{ $salary->notes ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Résumé</h3>
        <p><strong>Total des paiements:</strong> {{ number_format($salaries->sum('amount'), 2) }} MAD</p>
        <p><strong>Moyenne par paiement:</strong> {{ number_format($salaries->avg('amount'), 2) }} MAD</p>
        <p><strong>Nombre d'employés concernés:</strong> {{ $salaries->pluck('employee_id')->unique()->count() }}</p>
    </div>

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion d'entreprise</p>
    </div>
</body>
</html>







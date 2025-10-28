<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export des Produits - {{ date('d/m/Y') }}</title>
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
        .status.active { background-color: #28a745; color: #fff; }
        .status.inactive { background-color: #dc3545; color: #fff; }
        .amount {
            text-align: right;
            font-weight: bold;
        }
        .stock {
            text-align: center;
            font-weight: bold;
        }
        .stock.low { color: #ffc107; }
        .stock.out { color: #dc3545; }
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
        <h1>Export des Produits</h1>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
        <p>Total : {{ $products->count() }} produits</p>
    </div>

    @if($products->count() > 0)
        <div class="summary">
            <h3>Résumé</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-value">{{ $products->count() }}</div>
                    <div class="summary-label">Total Produits</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $products->where('is_active', true)->count() }}</div>
                    <div class="summary-label">Actifs</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $products->where('stock_quantity', '<=', 10)->count() }}</div>
                    <div class="summary-label">Stock Faible</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value">{{ $products->where('stock_quantity', 0)->count() }}</div>
                    <div class="summary-label">Rupture</div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Statut</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><strong>{{ $product->sku }}</strong></td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category ?? 'N/A' }}</td>
                        <td class="amount">{{ number_format($product->price, 2, ',', ' ') }} MAD</td>
                        <td class="stock {{ $product->stock_quantity <= 10 ? ($product->stock_quantity == 0 ? 'out' : 'low') : '' }}">
                            {{ $product->stock_quantity }}
                        </td>
                        <td>
                            <span class="status {{ $product->is_active ? 'active' : 'inactive' }}">
                                {{ $product->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>{{ Str::limit($product->description, 50) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <h3>Aucun produit trouvé</h3>
            <p>Il n'y a actuellement aucun produit à exporter.</p>
        </div>
    @endif

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion d'entreprise</p>
        <p>Page 1 - {{ date('d/m/Y H:i') }}</p>
    </div>
</body>
</html>




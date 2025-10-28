<div class="card mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-bolt"></i> Actions Rapides
        </h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <a href="{{ route('quotes.create') }}" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-file-invoice"></i><br>
                    Nouveau Devis
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('invoices.create') }}" class="btn btn-outline-success btn-block">
                    <i class="fas fa-receipt"></i><br>
                    Nouvelle Facture
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('orders.create') }}" class="btn btn-outline-warning btn-block">
                    <i class="fas fa-shopping-cart"></i><br>
                    Nouvelle Commande
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('products.create') }}" class="btn btn-outline-info btn-block">
                    <i class="fas fa-box"></i><br>
                    Nouveau Produit
                </a>
            </div>
        </div>
    </div>
</div>




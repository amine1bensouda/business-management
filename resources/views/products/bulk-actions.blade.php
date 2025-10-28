<!-- Modal pour les actions en lot -->
<div class="modal fade" id="bulkActionModal" tabindex="-1" aria-labelledby="bulkActionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkActionModalLabel">Actions en lot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="bulkActionForm" method="POST" action="{{ route('products.bulk-action') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bulkAction" class="form-label">Action à effectuer</label>
                        <select class="form-select" id="bulkAction" name="action" required>
                            <option value="">Sélectionner une action</option>
                            <option value="activate">Activer les produits</option>
                            <option value="deactivate">Désactiver les produits</option>
                            <option value="delete">Supprimer les produits</option>
                            <option value="update_stock">Modifier le stock</option>
                            <option value="update_price">Modifier les prix</option>
                        </select>
                    </div>

                    <!-- Options pour la modification du stock -->
                    <div id="stockOptions" class="row" style="display: none;">
                        <div class="col-md-6">
                            <label for="stockQuantity" class="form-label">Quantité</label>
                            <input type="number" class="form-control" id="stockQuantity" name="stock_quantity" min="0">
                        </div>
                        <div class="col-md-6">
                            <label for="stockAction" class="form-label">Action</label>
                            <select class="form-select" id="stockAction" name="stock_action">
                                <option value="set">Définir à</option>
                                <option value="add">Ajouter</option>
                                <option value="subtract">Soustraire</option>
                            </select>
                        </div>
                    </div>

                    <!-- Options pour la modification des prix -->
                    <div id="priceOptions" class="row" style="display: none;">
                        <div class="col-md-6">
                            <label for="priceValue" class="form-label">Valeur</label>
                            <input type="number" class="form-control" id="priceValue" name="price_value" step="0.01" min="0">
                        </div>
                        <div class="col-md-6">
                            <label for="priceAction" class="form-label">Action</label>
                            <select class="form-select" id="priceAction" name="price_action">
                                <option value="set">Définir à</option>
                                <option value="percentage_increase">Augmenter de (%)</option>
                                <option value="percentage_decrease">Diminuer de (%)</option>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <span id="selectedCount">0</span> produit(s) sélectionné(s)
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Exécuter l'action</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal pour l'import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Importer des produits</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('products.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="importFile" class="form-label">Fichier CSV</label>
                        <input type="file" class="form-control" id="importFile" name="file" accept=".csv,.txt" required>
                        <div class="form-text">
                            Format CSV avec les colonnes: name, sku, description, price, cost_price, stock_quantity, min_stock_level, unit, vat_rate, category, is_active
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention:</strong> L'import remplacera les produits existants avec le même SKU.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Importer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bulkActionSelect = document.getElementById('bulkAction');
    const stockOptions = document.getElementById('stockOptions');
    const priceOptions = document.getElementById('priceOptions');
    const selectedCountSpan = document.getElementById('selectedCount');
    
    // Gérer l'affichage des options selon l'action sélectionnée
    bulkActionSelect.addEventListener('change', function() {
        stockOptions.style.display = 'none';
        priceOptions.style.display = 'none';
        
        if (this.value === 'update_stock') {
            stockOptions.style.display = 'block';
        } else if (this.value === 'update_price') {
            priceOptions.style.display = 'block';
        }
    });
    
    // Mettre à jour le nombre de produits sélectionnés
    function updateSelectedCount() {
        const selectedCheckboxes = document.querySelectorAll('input[name="product_ids[]"]:checked');
        selectedCountSpan.textContent = selectedCheckboxes.length;
        
        // Activer/désactiver le bouton d'action en lot
        const bulkActionBtn = document.querySelector('[data-bs-target="#bulkActionModal"]');
        if (bulkActionBtn) {
            bulkActionBtn.disabled = selectedCheckboxes.length === 0;
        }
    }
    
    // Écouter les changements de sélection
    document.addEventListener('change', function(e) {
        if (e.target.name === 'product_ids[]') {
            updateSelectedCount();
        }
    });
    
    // Sélectionner/désélectionner tout
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('input[name="product_ids[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });
    
    // Initialiser le compteur
    updateSelectedCount();
    
    // Gérer la soumission du formulaire d'actions en lot
    document.getElementById('bulkActionForm').addEventListener('submit', function(e) {
        const selectedCheckboxes = document.querySelectorAll('input[name="product_ids[]"]:checked');
        if (selectedCheckboxes.length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un produit.');
            return;
        }
        
        // Ajouter les IDs sélectionnés au formulaire
        selectedCheckboxes.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'product_ids[]';
            input.value = checkbox.value;
            this.appendChild(input);
        });
    });
});
</script>







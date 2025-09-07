<?php include_once '../templates/header.php'; ?>

<h1 class="mb-4">Gestion Financière</h1>

<!-- Formulaire pour ajouter une transaction -->
<div class="card mb-4">
    <div class="card-header">
        Ajouter une Transaction
    </div>
    <div class="card-body">
        <form id="financeForm">
            <input type="hidden" id="financeId" name="finance_id">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="depense">Dépense</option>
                        <option value="recette">Recette</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="categorie" class="form-label">Catégorie</label>
                    <input type="text" class="form-control" id="categorie" name="categorie" required placeholder="Ex: Carburant, Entretien, Salaire...">
                </div>
                 <div class="col-md-4 mb-3">
                    <label for="montant" class="form-label">Montant (FCFA)</label>
                    <input type="number" step="0.01" class="form-control" id="montant" name="montant" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="date_operation" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date_operation" name="date_operation" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="chauffeurId" class="form-label">Chauffeur (Optionnel)</label>
                    <select class="form-select" id="chauffeurIdSelect" name="chauffeur_id">
                        <option value="">Aucun</option>
                        <!-- Options chargées par JavaScript -->
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="vehiculeId" class="form-label">Véhicule (Optionnel)</label>
                    <select class="form-select" id="vehiculeIdSelect" name="vehicule_id">
                        <option value="">Aucun</option>
                        <!-- Options chargées par JavaScript -->
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</div>

<!-- Tableau pour lister les transactions -->
<div class="card">
    <div class="card-header">
        Historique des Transactions
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Catégorie</th>
                    <th>Montant</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="financesTableBody">
                <!-- Les données seront chargées ici -->
            </tbody>
        </table>
    </div>
</div>

<script src="js/finances.js"></script>

<?php include_once '../templates/footer.php'; ?>

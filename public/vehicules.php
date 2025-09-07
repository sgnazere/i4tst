<?php include_once '../templates/header.php'; ?>

<h1 class="mb-4">Gestion des Véhicules</h1>

<!-- Formulaire pour ajouter/modifier un véhicule -->
<div class="card mb-4">
    <div class="card-header">
        Ajouter / Modifier un Véhicule
    </div>
    <div class="card-body">
        <form id="vehiculeForm">
            <input type="hidden" id="vehiculeId" name="vehicule_id">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="immatriculation" class="form-label">Immatriculation</label>
                    <input type="text" class="form-control" id="immatriculation" name="immatriculation" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="marque" class="form-label">Marque</label>
                    <input type="text" class="form-control" id="marque" name="marque">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="modele" class="form-label">Modèle</label>
                    <input type="text" class="form-control" id="modele" name="modele">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="annee" class="form-label">Année</label>
                    <input type="number" class="form-control" id="annee" name="annee">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="kilometrage" class="form-label">Kilométrage</label>
                    <input type="number" class="form-control" id="kilometrage" name="kilometrage">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="actif">Actif</option>
                        <option value="en_maintenance">En maintenance</option>
                        <option value="hors_service">Hors service</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" class="btn btn-secondary" id="cancelBtn" style="display: none;">Annuler</button>
        </form>
    </div>
</div>

<!-- Tableau pour lister les véhicules -->
<div class="card">
    <div class="card-header">
        Liste des Véhicules
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Immatriculation</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Année</th>
                    <th>Kilométrage</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="vehiculesTableBody">
                <!-- Les données des véhicules seront chargées ici par JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<script src="js/vehicules.js"></script>

<?php include_once '../templates/footer.php'; ?>

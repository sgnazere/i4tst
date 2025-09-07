<?php include_once '../templates/header.php'; ?>

<h1 class="mb-4">Gestion des Chauffeurs</h1>

<!-- Formulaire pour ajouter/modifier un chauffeur -->
<div class="card mb-4">
    <div class="card-header">
        Ajouter / Modifier un Chauffeur
    </div>
    <div class="card-body">
        <form id="chauffeurForm">
            <input type="hidden" id="chauffeurId" name="chauffeur_id">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="text" class="form-control" id="telephone" name="telephone">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="numero_permis" class="form-label">Numéro de Permis</label>
                    <input type="text" class="form-control" id="numero_permis" name="numero_permis" required>
                </div>
            </div>
             <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_embauche" class="form-label">Date d'embauche</label>
                    <input type="date" class="form-control" id="date_embauche" name="date_embauche">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="actif">Actif</option>
                        <option value="inactif">Inactif</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <textarea class="form-control" id="adresse" name="adresse" rows="2"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" class="btn btn-secondary" id="cancelBtn" style="display: none;">Annuler</button>
        </form>
    </div>
</div>

<!-- Tableau pour lister les chauffeurs -->
<div class="card">
    <div class="card-header">
        Liste des Chauffeurs
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>N° Permis</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="chauffeursTableBody">
                <!-- Les données des chauffeurs seront chargées ici par JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<script src="js/chauffeurs.js"></script>

<?php include_once '../templates/footer.php'; ?>

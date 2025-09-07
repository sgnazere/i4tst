<?php include_once '../templates/header.php'; ?>

<h1 class="mb-4">Gestion des Courses</h1>

<!-- Formulaire pour ajouter une course -->
<div class="card mb-4">
    <div class="card-header">
        Ajouter une Course
    </div>
    <div class="card-body">
        <form id="courseForm">
            <input type="hidden" id="courseId" name="course_id">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="chauffeurId" class="form-label">Chauffeur</label>
                    <select class="form-select" id="chauffeurIdSelect" name="chauffeur_id" required>
                        <!-- Options chargées par JavaScript -->
                        <option value="">Sélectionnez un chauffeur</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="vehiculeId" class="form-label">Véhicule</label>
                    <select class="form-select" id="vehiculeIdSelect" name="vehicule_id" required>
                        <!-- Options chargées par JavaScript -->
                        <option value="">Sélectionnez un véhicule</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_course" class="form-label">Date et Heure</label>
                    <input type="datetime-local" class="form-control" id="date_course" name="date_course" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="distance_km" class="form-label">Distance (km)</label>
                    <input type="number" step="0.1" class="form-control" id="distance_km" name="distance_km">
                </div>
            </div>
            <div class="row">
                 <div class="col-md-6 mb-3">
                    <label for="montant" class="form-label">Montant (€)</label>
                    <input type="number" step="0.01" class="form-control" id="montant" name="montant">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="nombre_passagers" class="form-label">Nombre de passagers</label>
                    <input type="number" class="form-control" id="nombre_passagers" name="nombre_passagers" value="1">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer la course</button>
        </form>
    </div>
</div>

<!-- Tableau pour lister les courses -->
<div class="card">
    <div class="card-header">
        Historique des Courses
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Chauffeur</th>
                    <th>Véhicule</th>
                    <th>Distance</th>
                    <th>Montant</th>
                    <th>Passagers</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="coursesTableBody">
                <!-- Les données seront chargées ici -->
            </tbody>
        </table>
    </div>
</div>

<script src="js/courses.js"></script>

<?php include_once '../templates/footer.php'; ?>

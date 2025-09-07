<?php include_once '../templates/header.php'; ?>

<h1 class="mb-4">Tableau de Bord</h1>

<div class="row">
    <!-- KPI: Total des Recettes -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Recettes Totales</h5>
                <h2 class="card-text" id="kpi-total-recettes">0.00 €</h2>
            </div>
        </div>
    </div>

    <!-- KPI: Total des Dépenses -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Dépenses Totales</h5>
                <h2 class="card-text" id="kpi-total-depenses">0.00 €</h2>
            </div>
        </div>
    </div>

    <!-- KPI: Bénéfice Net -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Bénéfice Net</h5>
                <h2 class="card-text" id="kpi-benefice-net">0.00 €</h2>
            </div>
        </div>
    </div>

    <!-- KPI: Total des Courses -->
    <div class="col-md-3 mb-4">
        <div class="card text-dark bg-warning">
            <div class="card-body">
                <h5 class="card-title">Total des Courses</h5>
                <h2 class="card-text" id="kpi-total-courses">0</h2>
            </div>
        </div>
    </div>
</div>

<!-- On pourrait ajouter des graphiques ici plus tard -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                Aperçu des activités (à venir)
            </div>
            <div class="card-body" style="height: 300px;">
                <!-- Espace pour un graphique -->
            </div>
        </div>
    </div>
</div>


<script src="js/dashboard.js"></script>

<?php include_once '../templates/footer.php'; ?>

<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once '../config/database.php';

$response = ['status' => 'error', 'message' => 'Rapport non spécifié.'];

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['type'])) {
        $reportType = $_GET['type'];

        if ($reportType === 'kpi_summary') {
            // 1. Total des courses (depuis la table courses)
            $totalCoursesStmt = $pdo->query("SELECT COUNT(*) as total FROM courses");
            $total_courses = $totalCoursesStmt->fetchColumn();

            // 2. Total des recettes (depuis la table finances)
            $recettesStmt = $pdo->query("SELECT SUM(montant) as total FROM finances WHERE type = 'recette'");
            $total_recettes = $recettesStmt->fetchColumn() ?: 0;

            // 3. Total des dépenses (depuis la table finances)
            $depensesStmt = $pdo->query("SELECT SUM(montant) as total FROM finances WHERE type = 'depense'");
            $total_depenses = $depensesStmt->fetchColumn() ?: 0;

            // 4. Bénéfice net
            $benefice_net = $total_recettes - $total_depenses;

            $data = [
                'total_courses' => (int)$total_courses,
                'total_recettes' => (float)$total_recettes,
                'total_depenses' => (float)$total_depenses,
                'benefice_net' => (float)$benefice_net
            ];

            $response = ['status' => 'success', 'data' => $data];
        }
    }

} catch (PDOException $e) {
    $response['message'] = 'Erreur de base de données: ' . $e->getMessage();
}

echo json_encode($response);
?>

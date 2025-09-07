<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once '../config/database.php';

$response = ['status' => 'error', 'message' => 'Une erreur est survenue.'];

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'GET':
            // Pour l'instant, on récupère tout. On ajoutera des filtres/rapports plus tard.
            $stmt = $pdo->query("SELECT * FROM finances ORDER BY date_operation DESC");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $response = ['status' => 'success', 'data' => $data];
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['type']) || empty($data['categorie']) || empty($data['montant']) || empty($data['date_operation'])) {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'Type, catégorie, montant et date sont obligatoires.'];
                break;
            }

            $sql = "INSERT INTO finances (type, categorie, montant, date_operation, description, chauffeur_id, vehicule_id, course_id)
                    VALUES (:type, :categorie, :montant, :date_operation, :description, :chauffeur_id, :vehicule_id, :course_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':type' => $data['type'],
                ':categorie' => $data['categorie'],
                ':montant' => $data['montant'],
                ':date_operation' => $data['date_operation'],
                ':description' => $data['description'] ?? null,
                ':chauffeur_id' => !empty($data['chauffeur_id']) ? $data['chauffeur_id'] : null,
                ':vehicule_id' => !empty($data['vehicule_id']) ? $data['vehicule_id'] : null,
                ':course_id' => !empty($data['course_id']) ? $data['course_id'] : null, // On le gère au cas où, même si le formulaire simple ne l'a pas
            ]);
            $response = ['status' => 'success', 'message' => 'Transaction ajoutée avec succès.'];
            break;

        case 'DELETE':
             if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("DELETE FROM finances WHERE finance_id = ?");
                $stmt->execute([$_GET['id']]);
                $response = ['status' => 'success', 'message' => 'Transaction supprimée avec succès.'];
            } else {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'ID de la transaction manquant.'];
            }
            break;

        default:
            header('HTTP/1.1 405 Method Not Allowed');
            $response = ['status' => 'error', 'message' => 'Méthode non autorisée'];
            break;
    }

} catch (PDOException $e) {
    $response['message'] = 'Erreur de base de données: ' . $e->getMessage();
}

echo json_encode($response);
?>

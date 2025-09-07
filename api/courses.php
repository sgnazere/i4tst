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
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
                $stmt->execute([$_GET['id']]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $sql = "SELECT
                            c.course_id,
                            c.date_course,
                            c.distance_km,
                            c.montant,
                            c.nombre_passagers,
                            CONCAT(ch.prenom, ' ', ch.nom) as chauffeur_nom,
                            v.immatriculation
                        FROM courses c
                        JOIN chauffeurs ch ON c.chauffeur_id = ch.chauffeur_id
                        JOIN vehicules v ON c.vehicule_id = v.vehicule_id
                        ORDER BY c.date_course DESC";
                $stmt = $pdo->query($sql);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            $response = ['status' => 'success', 'data' => $data];
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['chauffeur_id']) || empty($data['vehicule_id']) || empty($data['date_course'])) {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'Chauffeur, véhicule et date sont obligatoires.'];
                break;
            }

            // Note: Update logic for courses is not implemented for simplicity, only create.
            // A full implementation would require an edit form similar to the other modules.
            $sql = "INSERT INTO courses (chauffeur_id, vehicule_id, date_course, distance_km, montant, nombre_passagers) VALUES (:chauffeur_id, :vehicule_id, :date_course, :distance_km, :montant, :nombre_passagers)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':chauffeur_id' => $data['chauffeur_id'],
                ':vehicule_id' => $data['vehicule_id'],
                ':date_course' => $data['date_course'],
                ':distance_km' => $data['distance_km'] ?? null,
                ':montant' => $data['montant'] ?? null,
                ':nombre_passagers' => $data['nombre_passagers'] ?? 1
            ]);
            $response = ['status' => 'success', 'message' => 'Course ajoutée avec succès.'];
            break;

        case 'DELETE':
             if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = ?");
                $stmt->execute([$_GET['id']]);
                $response = ['status' => 'success', 'message' => 'Course supprimée avec succès.'];
            } else {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'ID de la course manquant.'];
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

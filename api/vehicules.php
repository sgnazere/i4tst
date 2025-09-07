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
                $stmt = $pdo->prepare("SELECT * FROM vehicules WHERE vehicule_id = ?");
                $stmt->execute([$_GET['id']]);
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $stmt = $pdo->query("SELECT * FROM vehicules ORDER BY marque, modele");
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            $response = ['status' => 'success', 'data' => $data];
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['immatriculation'])) {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'L\'immatriculation est obligatoire.'];
                break;
            }

            if (isset($data['vehicule_id']) && !empty($data['vehicule_id'])) {
                // Update
                $sql = "UPDATE vehicules SET immatriculation = :immatriculation, marque = :marque, modele = :modele, annee = :annee, kilometrage = :kilometrage, statut = :statut WHERE vehicule_id = :vehicule_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':immatriculation' => $data['immatriculation'],
                    ':marque' => $data['marque'] ?? null,
                    ':modele' => $data['modele'] ?? null,
                    ':annee' => $data['annee'] ?? null,
                    ':kilometrage' => $data['kilometrage'] ?? 0,
                    ':statut' => $data['statut'] ?? 'actif',
                    ':vehicule_id' => $data['vehicule_id']
                ]);
                $response = ['status' => 'success', 'message' => 'Véhicule mis à jour avec succès.'];
            } else {
                // Create
                $sql = "INSERT INTO vehicules (immatriculation, marque, modele, annee, kilometrage, statut) VALUES (:immatriculation, :marque, :modele, :annee, :kilometrage, :statut)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':immatriculation' => $data['immatriculation'],
                    ':marque' => $data['marque'] ?? null,
                    ':modele' => $data['modele'] ?? null,
                    ':annee' => $data['annee'] ?? null,
                    ':kilometrage' => $data['kilometrage'] ?? 0,
                    ':statut' => $data['statut'] ?? 'actif'
                ]);
                $response = ['status' => 'success', 'message' => 'Véhicule ajouté avec succès.'];
            }
            break;

        case 'DELETE':
            if (isset($_GET['id'])) {
                $stmt = $pdo->prepare("DELETE FROM vehicules WHERE vehicule_id = ?");
                $stmt->execute([$_GET['id']]);
                $response = ['status' => 'success', 'message' => 'Véhicule supprimé avec succès.'];
            } else {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'ID du véhicule manquant.'];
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

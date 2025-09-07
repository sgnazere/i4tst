<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Pour le développement, autoriser toutes les origines

require_once '../config/database.php';

$response = ['status' => 'error', 'message' => 'Une erreur est survenue.'];

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $method = $_SERVER['REQUEST_METHOD'];

    // Gérer les différentes méthodes de requête
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $stmt = $pdo->prepare("SELECT * FROM chauffeurs WHERE chauffeur_id = ?");
                $stmt->execute([$id]);
                $chauffeur = $stmt->fetch(PDO::FETCH_ASSOC);
                $response = ['status' => 'success', 'data' => $chauffeur];
            } else {
                $stmt = $pdo->query("SELECT chauffeur_id, nom, prenom, telephone, numero_permis, statut, date_embauche FROM chauffeurs ORDER BY nom, prenom");
                $chauffeurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $response = ['status' => 'success', 'data' => $chauffeurs];
            }
            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['nom']) || empty($data['prenom']) || empty($data['numero_permis'])) {
                 header('HTTP/1.1 400 Bad Request');
                 $response = ['status' => 'error', 'message' => 'Les champs nom, prénom et numéro de permis sont obligatoires.'];
                 break;
            }

            if (isset($data['chauffeur_id']) && !empty($data['chauffeur_id'])) {
                // Mise à jour
                $sql = "UPDATE chauffeurs SET nom = :nom, prenom = :prenom, telephone = :telephone, numero_permis = :numero_permis, date_embauche = :date_embauche, statut = :statut, adresse = :adresse WHERE chauffeur_id = :chauffeur_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nom' => $data['nom'],
                    ':prenom' => $data['prenom'],
                    ':telephone' => $data['telephone'] ?? null,
                    ':numero_permis' => $data['numero_permis'],
                    ':date_embauche' => !empty($data['date_embauche']) ? $data['date_embauche'] : null,
                    ':statut' => $data['statut'] ?? 'actif',
                    ':adresse' => $data['adresse'] ?? null,
                    ':chauffeur_id' => $data['chauffeur_id']
                ]);
                $response = ['status' => 'success', 'message' => 'Chauffeur mis à jour avec succès.'];
            } else {
                // Insertion
                $sql = "INSERT INTO chauffeurs (nom, prenom, telephone, numero_permis, date_embauche, statut, adresse) VALUES (:nom, :prenom, :telephone, :numero_permis, :date_embauche, :statut, :adresse)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nom' => $data['nom'],
                    ':prenom' => $data['prenom'],
                    ':telephone' => $data['telephone'] ?? null,
                    ':numero_permis' => $data['numero_permis'],
                    ':date_embauche' => !empty($data['date_embauche']) ? $data['date_embauche'] : null,
                    ':statut' => $data['statut'] ?? 'actif',
                    ':adresse' => $data['adresse'] ?? null
                ]);
                $response = ['status' => 'success', 'message' => 'Chauffeur ajouté avec succès.', 'data' => ['id' => $pdo->lastInsertId()]];
            }
            break;

        case 'DELETE':
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                $stmt = $pdo->prepare("DELETE FROM chauffeurs WHERE chauffeur_id = ?");
                $stmt->execute([$id]);
                $response = ['status' => 'success', 'message' => 'Chauffeur supprimé avec succès.'];
            } else {
                header('HTTP/1.1 400 Bad Request');
                $response = ['status' => 'error', 'message' => 'ID du chauffeur manquant.'];
            }
            break;

        default:
            header('HTTP/1.1 405 Method Not Allowed');
            $response = ['status' => 'error', 'message' => 'Méthode non autorisée'];
            break;
    }

} catch (PDOException $e) {
    // Ne pas exposer les détails de l'erreur en production
    $response['message'] = 'Erreur de base de données.';
    // Pour le débogage, vous pourriez vouloir logger $e->getMessage()
}

echo json_encode($response);
?>

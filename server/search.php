<?php
require('db.php');
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');


// Vérification de la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée'
    ]);
    exit;
}

// Vérification des paramètres requis
if (!isset($_POST['action']) || $_POST['action'] !== 'search' || !isset($_POST['term'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Paramètres manquants'
    ]);
    exit;
}

// Fonction pour valider et nettoyer les données
function sanitizeOutput($data) {
    if (is_array($data)) {
        return array_map('sanitizeOutput', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Fonction pour formater les dates
function formatDatabaseDate($date) {
    if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
        return null;
    }
    
    $datetime = new DateTime($date);
    return $datetime->format('Y-m-d');
}

// Validation et nettoyage du terme de recherche
$searchTerm = trim($_POST['term']);

if (empty($searchTerm)) {
    echo json_encode([
        'success' => false,
        'message' => 'Terme de recherche vide'
    ]);
    exit;
}

// Protection contre les injections
$searchTerm = htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8');

try {
    // Requête préparée pour rechercher des utilisateurs
    // Recherche dans nom, prenom, numero, id_unique
    $sql = "SELECT 
                id, 
                id_unique, 
                nom, 
                prenom, 
                numero, 
                abonement, 
                date_up, 
                date_ins 
            FROM utilisateur 
            WHERE 
                LOWER(nom) LIKE LOWER(:term1) OR 
                LOWER(prenom) LIKE LOWER(:term2) OR 
                numero LIKE :term3 OR 
                LOWER(id_unique) LIKE LOWER(:term4) OR
                CONCAT(LOWER(nom), ' ', LOWER(prenom)) LIKE LOWER(:term5) OR
                CONCAT(LOWER(prenom), ' ', LOWER(nom)) LIKE LOWER(:term6)
            ORDER BY 
                CASE 
                    WHEN LOWER(nom) LIKE LOWER(:exact_term1) THEN 1
                    WHEN LOWER(prenom) LIKE LOWER(:exact_term2) THEN 2
                    WHEN numero = :exact_number THEN 3
                    ELSE 4
                END,
                nom ASC
            LIMIT 50";
    
    $stmt = $db->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Erreur de préparation de la requête : ' . $db->errorInfo()[2]);
    }
    
    // Paramètres pour la recherche
    $searchPattern = '%' . $searchTerm . '%';
    $exactTerm = $searchTerm;
    
    // Binding des paramètres
    $stmt->bindParam(':term1', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':term2', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':term3', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':term4', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':term5', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':term6', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':exact_term1', $exactTerm, PDO::PARAM_STR);
    $stmt->bindParam(':exact_term2', $exactTerm, PDO::PARAM_STR);
    $stmt->bindParam(':exact_number', $exactTerm, PDO::PARAM_STR);
    
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Traitement et nettoyage des données utilisateurs
    $processedUsers = [];
    foreach ($users as $user) {
        $processedUser = [
            'id' => (int)$user['id'],
            'id_unique' => sanitizeOutput($user['id_unique']),
            'nom' => sanitizeOutput($user['nom']),
            'prenom' => sanitizeOutput($user['prenom']),
            'numero' => sanitizeOutput($user['numero']),
            'abonement' => formatDatabaseDate($user['abonement']),
            'date_up' => formatDatabaseDate($user['date_up']),
            'date_ins' => formatDatabaseDate($user['date_ins'])
        ];
        
        // Vérification de l'abonnement
        if (!empty($processedUser['abonement'])) {
            $abonementDate = new DateTime($processedUser['abonement']);
            $currentDate = new DateTime();
            $processedUser['is_subscription_active'] = $abonementDate >= $currentDate;
            $processedUser['days_remaining'] = max(0, $currentDate->diff($abonementDate)->days);
        } else {
            $processedUser['is_subscription_active'] = false;
            $processedUser['days_remaining'] = 0;
        }
        
        $processedUsers[] = $processedUser;
    }
    
    // Log de la recherche (optionnel)
    error_log("Recherche effectuée: terme='$searchTerm', résultats=" . count($processedUsers));
    
    // Réponse JSON avec succès
    echo json_encode([
        'success' => true,
        'message' => count($processedUsers) . ' utilisateur(s) trouvé(s)',
        'users' => $processedUsers,
        'search_term' => $searchTerm,
        'total_results' => count($processedUsers)
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // Erreur de base de données
    error_log('Erreur DB dans search_users.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données lors de la recherche'
    ]);

} catch (Exception $e) {
    // Autres erreurs
    error_log('Erreur dans search_users.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur : ' . $e->getMessage()
    ]);

} finally {
    // Fermeture de la connexion
    if (isset($stmt)) {
        $stmt = null;
    }
}
?>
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

// Vérification du paramètre d'action
if (!isset($_POST['action']) || $_POST['action'] !== 'get_users') {
    echo json_encode([
        'success' => false,
        'message' => 'Action non valide'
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
    
    // Retourner seulement la date sans l'heure
    $datetime = new DateTime($date);
    return $datetime->format('Y-m-d');
}

try {
    // Requête préparée pour récupérer tous les utilisateurs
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
            ORDER BY id DESC";
    
    $stmt = $db->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Erreur de préparation de la requête : ' . $db->errorInfo()[2]);
    }
    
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
    
    // Statistiques
    $totalUsers = count($processedUsers);
    $activeSubscriptions = array_filter($processedUsers, function($user) {
        return $user['is_subscription_active'];
    });
    $expiredSubscriptions = $totalUsers - count($activeSubscriptions);
    
    // Réponse JSON avec succès
    echo json_encode([
        'success' => true,
        'message' => 'Utilisateurs récupérés avec succès',
        'users' => $processedUsers,
        'stats' => [
            'total_users' => $totalUsers,
            'active_subscriptions' => count($activeSubscriptions),
            'expired_subscriptions' => $expiredSubscriptions
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // Erreur de base de données
    error_log('Erreur DB dans get_users.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données'
    ]);

} catch (Exception $e) {
    // Autres erreurs
    error_log('Erreur dans get_users.php: ' . $e->getMessage());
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
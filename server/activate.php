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
if (!isset($_POST['action']) || $_POST['action'] !== 'activate' || !isset($_POST['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Paramètres manquants'
    ]);
    exit;
}

// Validation de l'ID utilisateur
$userId = filter_var($_POST['user_id'], FILTER_VALIDATE_INT);

if ($userId === false || $userId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'ID utilisateur invalide'
    ]);
    exit;
}

// Fonction pour générer la date d'expiration (1 an à partir d'aujourd'hui)
function generateExpirationDate() {
    $currentDate = new DateTime();
    $expirationDate = clone $currentDate;
    $expirationDate->add(new DateInterval('P1Y')); // Ajouter 1 année
    return $expirationDate->format('Y-m-d'); // Format sans heure
}

// Fonction pour valider l'existence de l'utilisateur
function userExists($db, $userId) {
    $sql = "SELECT id FROM utilisateur WHERE id = :user_id LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch() !== false;
}

try {
    // Vérifier que l'utilisateur existe
    if (!userExists($db, $userId)) {
        echo json_encode([
            'success' => false,
            'message' => 'Utilisateur introuvable'
        ]);
        exit;
    }
    
    // Générer la date d'expiration (1 an à partir d'aujourd'hui)
    $expirationDate = generateExpirationDate();
    $currentDateTime = date('Y-m-d H:i:s');
    
    // Commencer une transaction pour assurer la cohérence
    $db->beginTransaction();
    
    // Requête préparée pour activer l'abonnement
    $sql = "UPDATE utilisateur 
            SET 
                abonement = :expiration_date,
                date_up = :current_date,prix=0
            WHERE id = :user_id";
    
    $stmt = $db->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Erreur de préparation de la requête : ' . $db->errorInfo()[2]);
    }
    
    // Binding des paramètres
    $stmt->bindParam(':expiration_date', $expirationDate, PDO::PARAM_STR);
    $stmt->bindParam(':current_date', $currentDateTime, PDO::PARAM_STR);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    
    // Exécution de la requête
    $result = $stmt->execute();
    
    if (!$result) {
        throw new Exception('Erreur lors de l\'exécution de la requête');
    }
    
    // Vérifier que la mise à jour a bien eu lieu
    $affectedRows = $stmt->rowCount();
    
    if ($affectedRows === 0) {
        throw new Exception('Aucune ligne mise à jour - utilisateur peut-être inexistant');
    }
    
    // Valider la transaction
    $db->commit();
    
    // Log de l'activation
    error_log("Abonnement activé pour l'utilisateur ID: $userId, expiration: $expirationDate");
    
    // Récupérer les informations mises à jour de l'utilisateur pour la réponse
    $sql_user = "SELECT nom, prenom, abonement FROM utilisateur WHERE id = :user_id";
    $stmt_user = $db->prepare($sql_user);
    $stmt_user->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt_user->execute();
    $userData = $stmt_user->fetch(PDO::FETCH_ASSOC);
    
    // Calculer le nombre de jours jusqu'à l'expiration
    $expirationDateTime = new DateTime($expirationDate);
    $currentDateTime = new DateTime();
    $interval = $currentDateTime->diff($expirationDateTime);
    $daysRemaining = $interval->days;
    
    // Réponse JSON avec succès
    echo json_encode([
        'success' => true,
        'message' => 'Abonnement activé avec succès',
        'data' => [
            'user_id' => $userId,
            'user_name' => htmlspecialchars($userData['nom'] . ' ' . $userData['prenom'], ENT_QUOTES, 'UTF-8'),
            'expiration_date' => $expirationDate,
            'days_remaining' => $daysRemaining,
            'activated_on' => date('Y-m-d H:i:s')
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // Rollback en cas d'erreur
    if ($db->inTransaction()) {
        $db->rollback();
    }
    
    error_log('Erreur DB dans activate_subscription.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur de base de données lors de l\'activation'
    ]);

} catch (Exception $e) {
    // Rollback en cas d'erreur
    if ($db->inTransaction()) {
        $db->rollback();
    }
    
    error_log('Erreur dans activate_subscription.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur : ' . $e->getMessage()
    ]);

} finally {
    // Fermeture des connexions
    if (isset($stmt)) {
        $stmt = null;
    }
    if (isset($stmt_user)) {
        $stmt_user = null;
    }
}
?>
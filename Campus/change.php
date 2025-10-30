<?php
// AFFICHER LES ERREURS POUR LE DÉBOGAGE
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('../server/index.php');

// Définir le type de contenu JSON
header('Content-Type: application/json');

// Vérifier que la requête est en POST
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer les données POST
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

// Récupérer les cookies d'authentification
$id_unique = isset($_COOKIE['6e1c1e0942289efc7f35b10478a46bca']) ? $_COOKIE['6e1c1e0942289efc7f35b10478a46bca'] : '';
$token = isset($_COOKIE['94a08da1fecbb6e8b46990538c7b50b2']) ? $_COOKIE['94a08da1fecbb6e8b46990538c7b50b2'] : '';

// Vérifier que les cookies sont présents
if(empty($id_unique) || empty($token)) {
    echo json_encode(['success' => false, 'message' => 'Session expirée. Veuillez vous reconnecter.']);
    exit;
}

// Validation des données
if(empty($password) || empty($confirm_password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
    exit;
}

// Vérifier que les mots de passe correspondent
if($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Les mots de passe ne correspondent pas']);
    exit;
}

// Vérifier la longueur du mot de passe
if(strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères']);
    exit;
}

// Vérifier la présence de caractères spéciaux
if(!preg_match('/[@!#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
    echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins un caractère spécial']);
    exit;
}

try {
    // Vérifier que la connexion PDO existe
    // La variable peut être $pdo, $db, $conn - ajustez selon votre fichier server/index.php
    if(!isset($pdo) && !isset($db)) {
        echo json_encode(['success' => false, 'message' => 'Erreur: Connexion à la base de données non disponible']);
        exit;
    }
    
    // Utiliser la bonne variable (ajustez si nécessaire)
    $connection = isset($pdo) ? $pdo : $db;
    
    // SYNTAXE PDO - Vérifier que l'utilisateur existe avec cet id_unique et token
    $query = "SELECT id, mdp FROM utilisateur WHERE id_unique = :id_unique AND token = :token LIMIT 1";
    $stmt = $connection->prepare($query);
    
    if(!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Erreur de préparation de la requête']);
        exit;
    }
    
    // SYNTAXE PDO - Bind et execute
    $stmt->execute([
        ':id_unique' => $id_unique,
        ':token' => $token
    ]);
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$user) {
        echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé ou session invalide']);
        exit;
    }
    
    $user_id = $user['id'];
    $old_password = $user['mdp'];
    
    // Hasher le nouveau mot de passe avec le même système que lors de l'inscription
    $mdp1 = md5($password);
    $hashed_password = crypt($mdp1, '$6$');
    
    // Mettre à jour le mot de passe dans la base de données - SYNTAXE PDO
    $update_query = "UPDATE utilisateur SET mdp = :mdp WHERE id_unique = :id_unique AND token = :token";
    $update_stmt = $connection->prepare($update_query);
    
    if(!$update_stmt) {
        echo json_encode(['success' => false, 'message' => 'Erreur de préparation de la requête de mise à jour']);
        exit;
    }
    
    $update_result = $update_stmt->execute([
        ':mdp' => $hashed_password,
        ':id_unique' => $id_unique,
        ':token' => $token
    ]);
    
    if($update_result) {
        if($update_stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Mot de passe modifié avec succès !']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Aucune modification effectuée. Le mot de passe est peut-être identique.']);
        }
    } else {
        $errorInfo = $update_stmt->errorInfo();
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour: ' . $errorInfo[2]]);
    }
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>
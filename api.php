<?php
// Indiquer que la réponse sera en texte brut (optionnel)
header('Content-Type: text/plain');

// Connexion à la base de données (à adapter selon ta configuration)
try {
    $db = new PDO('mysql:host=localhost;dbname=u304010304_savoire', 'u304010304_arcane', '78I81ss26&');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Récupérer le message soit depuis $_POST['Message'] soit via le flux brut
if (isset($_POST['Message']) && !empty($_POST['Message'])) {
    $message = $_POST['Message'];
} else {
    $message = file_get_contents("php://input");
}

// Vérifier que le message n'est pas vide
if (empty($message)) {
    echo "No message received.";
    exit;
}

// Extraction du numéro de téléphone
if (preg_match('/du\s*(\d+)[,]?/', $message, $matchNumero)) {
    $numero = $matchNumero[1];
} else {
    $numero = "Numéro non trouvé";
}

// Extraction du solde
if (preg_match('/Vous avez recu\s*([\d,\.]+)\s*FCFA/', $message, $matchSolde)) {
    // Supprimer la virgule pour convertir "1,000.00" en "1000.00"
    $solde = str_replace(',', '', $matchSolde[1]);
    // Enlever ".00" à la fin si présent
    $solde = preg_replace('/\.00$/', '', $solde);
} else {
    $solde = "Solde non trouvé";
}

// Générer un identifiant unique
$id_unique = bin2hex(random_bytes(12));
if($numero=="Numéro non trouvé"){
    
}else{
// Enregistrement dans la base de données
try {
    $orange = $db->prepare("INSERT INTO orange (id_unique, numero, message, solde) VALUES (?, ?, ?, ?)");
    $orange->execute([$id_unique, $numero, $message, $solde]);
    echo "Enregistrement réussi dans la base de données.\n";
} catch (PDOException $e) {
    echo "Erreur d'insertion dans la base de données: " . $e->getMessage();
}
}

// Enregistrement dans un fichier
$dateTime = date("Y-m-d H:i:s");
$logEntry = "[" . $dateTime . "] Numéro: " . $numero . " | Solde: " . $solde . " | Message: " . $message . "\n";
$file = 'messages.txt';

if (file_put_contents($file, $logEntry, FILE_APPEND) !== false) {
    echo "Enregistrement réussi dans " . $file;
} else {
    echo "Échec de l'enregistrement dans le fichier.";
}
?>

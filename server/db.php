<?php
session_start();

// Bloque les bots
if (
    empty($_SERVER['HTTP_USER_AGENT']) ||
    preg_match('/(curl|wget|python|nikto|scan)/i', $_SERVER['HTTP_USER_AGENT'])
) {
    header('HTTP/1.1 403 Forbidden');
    exit('Bot non autorisé.');
}


require('cookie.php');
sleep(1);
class Rabo{
  private $host='localhost';
  private $name='u629184882_JCDIGITE';
  private $user='u629184882_MAMLY';
  private $pass='78I81ss26&';
  private $connexion;

 //private $host='localhost';
 //private $name='savoire';
// private $user='root';
 //private $pass='';
// private $connexion;

  function __construct($host=null,$name=null,$pass=null,$user=null){
    if($host != null){
      $this->host=$host;
      $this->name=$name;
      $this->user=$user;
      $this->pass=$pass;

    }
    try {
      $this->connexion= new PDO('mysql:host='.$this->host.';dbname='.$this->name,$this->user,$this->pass,array(PDO::MYSQL_ATTR_INIT_COMMAND=>'SET NAMES UTF8',PDO::ATTR_ERRMODE=>PDO::ERRMODE_WARNING));
    } catch (PDOException $e) {
      echo "ERREUR DE CONNEXION A LA BASE DE DONNEE";
      die();
    }
  }

  public function DB(){
    $req=$this->connexion;
    return $req;
  }

}

  $dbb= new Rabo();
  $db=$dbb->DB();



    // Récupérer toutes les commandes
    $stmtCommand = $db->prepare("SELECT * FROM utilisateur");
    $stmtCommand->execute();
    $commands = $stmtCommand->fetchAll(PDO::FETCH_ASSOC);

    if ($commands) {
        // Récupérer un paiement (enregistrement dans orange avec utilisé = 0)
        $stmtOrange = $db->prepare("SELECT * FROM orange WHERE utilisé = ? LIMIT 1");
        $stmtOrange->execute(["0"]);
        $orange = $stmtOrange->fetch(PDO::FETCH_ASSOC);

        if ($orange) {
            // Parcourir les commandes pour trouver une correspondance avec le paiement
            foreach ($commands as $command) {
                if ($command['numero'] == $orange['numero'] && $command['prix'] == $orange['solde']) {
                    
                    // Marquer le paiement comme utilisé
                    $updateOrange = $db->prepare("UPDATE orange SET utilisé = ? WHERE id_unique = ?");
                    $updateOrange->execute(["1", $orange['id_unique']]);
                    
                    
                    // Si aucun code promo n'est utilisé
                   
                       $date1=12*2592000;
                       $time2=date('Y-m-d',time()+$date1);
                        $updateCommand = $db->prepare("UPDATE utilisateur SET abonement = ?, prix = ? WHERE id_unique = ?");
                        $updateCommand->execute([$time2, "0", $command['id_unique']]);
                        
                        // Mise à jour du capital de l'entreprise
                       
                    
                   }

                 }


}
}


$cours = $db->prepare('SELECT * FROM covoiturage');
$cours->execute();
$cours = $cours->fetchAll();
if($cours){
  
  foreach ($cours as $key) {
     $jour1=time()-strtotime($key['date_publication']);
$jour=floor($jour1/86400)*(-1);
if($jour<-14){
  $del=$db->prepare("DELETE  FROM covoiturage WHERE id_unique=?");
  $del->execute([$key['id_unique']]);
}

}}


$cours1 = $db->prepare('SELECT * FROM cours');
$cours1->execute();
$cours1 = $cours1->fetchAll();
if($cours1){
  
  foreach ($cours1 as $key) {
     $jour1=strtotime($key['date1']);
$jour=time();
if($jour>$jour1){
  $del=$db->prepare("DELETE  FROM cours WHERE id_produit=?");
  $del->execute([$key['id_produit']]);
}

}}

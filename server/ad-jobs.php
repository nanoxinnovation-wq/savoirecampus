<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
    $nom=trim($_POST['nom']);
    $université=trim($_POST['université']);
    $numero=trim($_POST['numero']);
    $contenu=trim($_POST['contenu']);
    $salaire=trim($_POST['salaire']);
    $lieu=trim($_POST['lieu']);
    $condition=trim($_POST['condition']);
    // verifion si le nom n'est pas vide
   if(empty($nom)){
    echo "<center>Veuillez le nom du jobs.</center>";
    exit;
}else if(strlen($nom) < 2){
    echo "<center>Le nom saisi est incorrect.</center>";
}else if(empty($université)){
    echo "<center>Veuillez sélectionner l'université ciblé.</center>";
    exit;
}else if(empty($contenu)){
    echo "<center>Ce champ ne doit pas être vide.</center>";
    exit;
}else if(empty($numero)){
    echo "<center>Veuillez indiquer le numéro a contacté pour ce jobs.</center>";
    exit;
}else if(empty($condition)){
    echo "<center>Veuillez entrez les condition a repecté.</center>";
    exit;
}else if(empty($lieu)){
    echo "<center>Veuillez entrez l'aemplacement de l'entreprise.</center>";
    exit;
}else{
          
               $id_jobs=bin2hex(random_bytes(8));
               
            $req=$db->prepare("INSERT INTO jobs(id_jobs,nom,université,contenu,numero,salaire,conditions,lieu,date_expire) VALUES(?,?,?,?,?,?,?,?,?)");
            $req->execute([$id_jobs,$nom,$université,$contenu,$numero,$salaire,$condition,$lieu,(time()+1184400)]);
               echo "ok";
               exit;
          
          }
      


    
   
}else{
    echo "Attention erreur";
    exit;
}
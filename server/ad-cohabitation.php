<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
   $res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
   $res->execute([$_SESSION['id_unique'],$_SESSION['token']]);
   $res=$res->fetch();
    $loyer=trim($_POST['loyer']);
    $localisation=trim($_POST['localisation']);
    $condition=trim($_POST['condition']);
    $condition1=trim($_POST['condition1']);
   
    // verifion si le nom n'est pas vide
    if(empty($localisation)){
    echo "<center>Ce champ ne doit pas être vide.</center>";
    exit;
}else if(empty($loyer)){
    echo "<center>Veuillez indiquer le prix du loyer.</center>";
    exit;
}else if(empty($condition)){
    echo "<center>Veuillez indiquer les conditions du ballieur a mettre néan s'il n'y a pas de condition.</center>";
    exit;
}else if(empty($condition1)){
    echo "<center>Veuillez indiquer vos condition du ballieur a mettre néan s'il n'y a pas de condition.</center>";
    exit;
}else{
          
               $id_cohabitation=bin2hex(random_bytes(8));
               
            $req=$db->prepare("INSERT INTO cohabitation(id_habitation,id_unique,nom,prenom,numero,université,filière,localisation,loyer,condition_ballieur,votre_condition) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
            $req->execute([$id_cohabitation,$_SESSION['id_unique'],$_SESSION['nom'],$_SESSION['prenom'],$_SESSION['numero'],$res['université'],$res['filière'],$localisation,$loyer,$condition,$condition1]);
               echo "ok";
               exit;
          
          }
      


    
   
}else{
    echo "Attention erreur";
    exit;
}
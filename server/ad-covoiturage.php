<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
   $res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
   $res->execute([$_SESSION['id_unique'],$_SESSION['token']]);
   $res=$res->fetch();
    $type=trim($_POST['type']);
    $marque=trim($_POST['marque']);
    $année=trim($_POST['année']);
    $appartenance=trim($_POST['appartenance']);
    $depart=trim($_POST['depart']);
    $arrivée=trim($_POST['arrivée']);
    $condition=trim($_POST['condition']);
    $traget=trim($_POST['traget']);
   
    // verifion si le nom n'est pas vide
   if(empty($type)){
    echo "<center>Veuillez sélectionner le type de votre engin.</center>";
    exit;
}else if(strlen($type) < 2){
    echo "<center>Le type d’engin saisi est incorrect.</center>";
}else if(empty($marque)){
    echo "<center>Veuillez entrer la marque de votre engin.</center>";
    exit;
}else if(empty($appartenance)){
    echo "<center>Ce champ ne doit pas être vide.</center>";
    exit;
}else if(empty($depart)){
    echo "<center>Veuillez indiquer votre lieu de départ.</center>";
    exit;
}else if(empty($arrivée)){
    echo "<center>Veuillez indiquer votre lieu d’arrivée.</center>";
    exit;
}else if(empty($traget)){
    echo "<center>Veuillez indiquer le nombre de fois que vous effectuez ce trajet par semaine.</center>";
    exit;
}else if(empty($année)){
    echo "<center>Veuillez indiquer l'ancienneté de votre engin.</center>";
    exit;
}else if(empty($condition)){
    echo "<center>Veuillez rédiger vos conditions de covoiturage.</center>";
    exit;
}else{
          
               $id_unique=bin2hex(random_bytes(8));
               
            $req=$db->prepare("INSERT INTO covoiturage(id_unique,id_unique1,nom,prenom,numero,université,niveau,filière,type,marque,année,appartenance,départ,arrivée,temps_traget,conditions) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $req->execute([$id_unique,$_SESSION['id_unique'],$_SESSION['nom'],$_SESSION['prenom'],$_SESSION['numero'],$res['université'],$res['niveau'],$res['filière'],$type,$marque,$année,$appartenance,$depart,$arrivée,$traget,$condition]);
               echo "ok";
               exit;
          
          }
      


    
   
}else{
    echo "Attention erreur";
    exit;
}
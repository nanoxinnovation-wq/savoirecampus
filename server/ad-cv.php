<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
   $res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
   $res->execute([$_SESSION['id_unique'],$_SESSION['token']]);
   $res=$res->fetch();
    $type=trim($_POST['type']);
    $poste=trim($_POST['poste']);
    $entreprise=trim($_POST['entreprise']);
    $cursuce_scolaire=trim($_POST['cursuce_scolaire']);
    $experience=trim($_POST['experience']);   
    // verifion si le nom n'est pas vide
    if(empty($type)){
    echo "<center>Ce champ ne doit pas être vide.</center>";
    exit;
}else if(empty($cursuce_scolaire)){
    echo "<center>Veuillez indiquer votre parcoure scolaire et universitaire.</center>";
    exit;
}else if(empty($experience)){
    echo "<center>Veuillez indiquer vos experience personnelle.</center>";
    exit;
}else{
          
               $id_cv=bin2hex(random_bytes(8));
               
            $req=$db->prepare("INSERT INTO cv_et_lm(id_cv,id_unique,nom,prenom,université,filière,numero,type_document,cursuce_scolaire,experience,poste,entreprise) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
            $req->execute([$id_cv,$_SESSION['id_unique'],$_SESSION['nom'],$_SESSION['prenom'],$res['université'],$res['filière'],$_SESSION['numero'],$type,$cursuce_scolaire,$experience,$poste,$entreprise]);
               echo "ok";
               exit;
          
          }
      


    
   
}else{
    echo "Attention erreur";
    exit;
}
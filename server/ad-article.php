<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
   $res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
   $res->execute([$_SESSION['id_unique'],$_SESSION['token']]);
   $res=$res->fetch();
    $titre=trim($_POST['titre']);
    $qualité=trim($_POST['qualité']);
    $prix=trim($_POST['prix']);
    // verifion si le nom n'est pas vide
   if (empty($titre)) {
    echo "<center>Veuillez entrer le nom du produit.</center>";
    exit;
} else if (strlen($titre) < 2) {
    echo "<center>Le nom saisi est trop court ou incorrect.</center>";
    exit;
} else if (empty($qualité)) {
    echo "<center>Veuillez choisir la qualité de votre article de commerçe.</center>";
    exit;
} else if (empty($prix)) {
    echo "<center>Veuillez entrez votre prix.</center>";
    exit;
} 
else  if(isset($_FILES['fichier'])){
         $image_produit=$_FILES['fichier'];

          $direnction='../Article/';
          $extensionvalide=['png','jpeg','jpg','webp'];
          if(!file_exists($direnction)){
        mkdir($direnction,0777,true);
        }

        $file1=basename($image_produit['name']);
        $extension1=strtolower(pathinfo($file1,PATHINFO_EXTENSION));
        // verification des extension
        if(in_array($extension1, $extensionvalide)){
          $nom1=bin2hex(random_bytes(6));
          $image1=$nom1.".".$extension1;
          $upload1=$direnction.$image1;

         

          if(move_uploaded_file($image_produit['tmp_name'], $upload1)){
            
               $image1=$image1;
               // l'enregistrement au niveau de la base de donnée
               $id_marché=bin2hex(random_bytes(8));
               
            $req=$db->prepare("INSERT INTO marché(id_unique,id_marcher,nom,prenom,université,filière,produit,prix,qualité,photo,numero) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
            $req->execute([$_SESSION['id_unique'],$id_marché,$res['nom'],$res['prenom'],$res['université'],$res['filière'],$titre,$prix,$qualité,$image1,$res['numero']]);
               echo "ok";
               exit;
          
          }else{
            echo "<center>Erreur l'or du transfère du fichier";
            exit;
          }
      }else{
        echo "<center>L'extension de image est invalide";
        exit;
      }


    }else{
         echo "<center>Veuillez choisir une image";
        exit;
    }
   
}else{
    echo "Attention erreur";
    exit;
}
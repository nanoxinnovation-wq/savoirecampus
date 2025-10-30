<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
   
    $université=trim($_POST['université']);
    $nom=trim($_POST['nom']);
    $niveau=trim($_POST['niveau']);
    $prix=htmlspecialchars(htmlentities(trim($_POST['prix'])));
    $contenu=trim($_POST['contenu']);
    $lieu=trim($_POST['lieu']);
    $date1=htmlspecialchars(htmlentities(trim($_POST['date1'])));
    $heure=htmlspecialchars(htmlentities(trim($_POST['heure'])));
    $date2=htmlspecialchars(htmlentities(trim($_POST['date2'])));
    $filière=trim($_POST['filière']);
    // verifion si le nom n'est pas vide
   if (empty($nom)) {
    echo "<center>Veuillez entrer le nom de la formation.</center>";
    exit;
} else if (strlen($nom) < 2) {
    echo "<center>Le nom saisi est trop court ou incorrect.</center>";
    exit;
} else if (empty($université)) {
    echo "<center>Veuillez choisir une université.</center>";
    exit;
} else if (empty($niveau)) {
    echo "<center>Veuillez sélectionner le type de formation.</center>";
    exit;
} else if (empty($lieu)) {
    echo "<center>Veuillez indiquer le lieu où se tiendra la formation.</center>";
    exit;
} else if (empty($contenu)) {
    echo "<center>Veuillez fournir une description claire de la formation.</center>";
    exit;
} else if (empty($date1)) {
    echo "<center>Veuillez saisir la date de début de la formation.</center>";
    exit;
} else if (empty($heure)) {
    echo "<center>Veuillez indiquer l’heure de début de la formation.</center>";
    exit;
} else if (empty($date2)) {
    echo "<center>Veuillez saisir la date de fin de la formation.</center>";
    exit;
}
else  if(isset($_FILES['fichier'])){
         $image_produit=$_FILES['fichier'];

          $direnction='../Formation/';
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
               $id_produit=bin2hex(random_bytes(8));
               
            $req=$db->prepare("INSERT INTO cours(id_produit,id_client,nom,université,prix,numero,filière,fichier,type_de_formation,contenu,date1,heure,date2,lieu) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $req->execute([$id_produit,$_SESSION['id_unique'],$nom,$université,$prix,$_SESSION['numero'],$filière,$image1,$niveau,$contenu,$date1,$heure,$date2,$lieu]);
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
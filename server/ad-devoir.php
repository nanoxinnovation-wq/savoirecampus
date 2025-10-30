<?php 
require('db.php');
if($_SERVER['REQUEST_METHOD']=="POST"){
   
    $université=trim($_POST['université']);
    $nom=trim($_POST['nom']);
    $niveau=trim($_POST['niveau']);
    $correction=trim($_POST['correction']);
    $session=trim($_POST['session']);
    $filière=trim($_POST['filière']);
    


    // verifion si le nom n'est pas vide
   if(empty($nom)){
        echo "<center>Veuillez entrez un nom";
        exit;
    }else if(strlen($nom)<2){
       echo "<center>Le nom entrez est incorrect";
    }else if(empty($université)){
        echo "<center>Veuillez choisir l'université";
        exit;
    }else if(empty($filière)){
         echo "<center>Veuillez choisir la filière";
        exit;
    }else if(empty($session)){
         echo "<center>Veuillez choisir la session de composition du sujet";
        exit;
    }else if(empty($correction)){
         echo "<center>Ce champs est obligatoire";
        exit;
    }else if(empty($niveau)){
         echo "<center>Veuillez choisir le niveau d'étude";
        exit;
    }else  if(isset($_FILES['fichier'])){
         $image_produit=$_FILES['fichier'];

          $direnction='../Fichier/';
          $extensionvalide=['docx','pdf'];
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
               
            $req=$db->prepare("INSERT INTO devoir(id_produit,nom,université,niveau,filière,sessions,correction,fichier) VALUES(?,?,?,?,?,?,?,?)");
            $req->execute([$id_produit,$nom,$université,$niveau,$filière,$session,$correction,$image1]);
               echo "ok";
               exit;
          
          }else{
            echo "<center>Erreur l'or du transfère du fichier";
            exit;
          }
      }else{
        echo "<center>L'extension de l'une des deux image est invalide";
        exit;
      }


    }else{
         echo "<center>Veuillez renseigné un fichier";
        exit;
    }
   
}else{
    echo "Attention erreur";
    exit;
}
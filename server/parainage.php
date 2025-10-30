<?php
require('db.php');
if($_SERVER['REQUEST_METHOD']!="POST"){
	echo "ERREUR";
	exit;
}elseif ($_SERVER['REQUEST_METHOD']=="POST") {
	# code...
	if(!empty($_POST)){
		extract($_POST);
		$valide=true;
	// pour la verification du numéro de téléphon


	$numero=htmlspecialchars(trim($_POST['numero']));
	$id_unique=trim($_POST['id_unique']);


        
        if(empty($numero)){
      $valide=false;
     echo "<center>Le numéro de téléphone est obligatoire!";
     exit;
	}elseif(!preg_match('/^[0-9]+$/', $numero)){
		$valide=false;
		echo "<center>Votre numéro de téléphone doit contenir que des chiffres et non d'autre caractère";
		exit;
	}elseif($numero != strip_tags($numero)){
		$valide=false;
		echo "<center>Le numéro de téléphone entrez est invalide!";
		exit;
	}elseif(mb_strlen($numero)<8){
		$valide=false;
		echo "<center>Le numéro de téléphone entrez est invalide!";
		exit;
	}else{
    
  
		if($valide){
			
			
			$req=$db->prepare('INSERT INTO parainage(id_unique,numero)VALUES(?,?)');
			$req->execute([$id_unique,$numero]);

			echo "ok";
			

		}
	}
	
// la fin exclut les deux balise ferment
}
}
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


	$valide=htmlspecialchars(trim($_POST['valide']));



        
        if(empty($valide)){
      $valide=false;
     echo "<center>Le numéro de téléphone est obligatoire!";
     exit;
	}else{
    
  
		if($valide){
			
			
			$req=$db->prepare('UPDATE utilisateur SET valide=? WHERE id_unique=?');
			$req->execute([$valide,$_SESSION['id_unique']]);

			echo "ok";
			

		}
	}
	
// la fin exclut les deux balise ferment
}
}
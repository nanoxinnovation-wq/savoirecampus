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
	
	$numero=htmlspecialchars(trim($_POST['numero']));
	$mdp=trim($_POST['mdp']);

        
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
	}elseif(mb_strlen($numero)>8){
		$valide=false;
		echo "<center>Le numéro de téléphone entrez est invalide!";
		exit;
	}else{
    
    if(empty($mdp)){
      $valide=false;
     echo "<center>Le mot de passe est obligatoire!";
     exit;
	}elseif(mb_strlen($mdp)<6){
		$valide=false;
		echo "<center>Le motde passe doit contenir au moins 6 caractères!";
		exit;
	}elseif(mb_strlen($mdp)>20){
		$valide=false;
		echo "<center>Le mot de passe entrez est trop long!";
		exit;
	}else{
	    

	 
	    	$mdp1=md5($mdp);
	    	$mdp=crypt($mdp1,"$6$");
	    	$req=$db->prepare("SELECT * FROM utilisateur WHERE numero=? AND mdp=?");
	    	$req->execute([$numero,$mdp]);
	    	$req=$req->fetch();
	    	if(!$req){
	    		$valide=false;
	    		echo "<center>Le numéro de téléphone ou le mot de passe est incorrect!";
	    	}else{
           $_SESSION['id_unique']=$req['id_unique'];
           $_SESSION['nom']=$req['nom'];
           $_SESSION['prenom']=$req['prenom'];
           $_SESSION['numero']=$req['numero'];
           $token=bin2hex(random_bytes(24));
           $update=$db->prepare("UPDATE utilisateur SET token=? WHERE id_unique=? AND numero=?");
           $update->execute([$token,$req['id_unique'],$req['numero']]);
           $_SESSION['token']=$token;
           setcookie(md5('id_unique'),$req['id_unique'],time()+(60*60*60*19),"/");
			setcookie(md5('token'),$token,time()+(60*60*60*19),"/");
			setcookie(md5('nom'),$req['nom'],time()+(60*60*60*19),"/",false,true);
			setcookie(md5('prenom'),$req['prenom'],time()+(60*60*60*19),"/",false,true);
			setcookie(md5('numero'),$req['numero'],time()+(60*60*60*19),"/",false,true);
           echo "ok";

           	    	}
	    
	
	//pour le mot de passe	
	}

//fin pour le else du numéro
	}


// la fin exclut les deux balise ferment
}
}
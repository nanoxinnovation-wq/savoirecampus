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
	// pour la verification du numéro de téléphone

$res=$db->prepare('SELECT COUNT(*) FROM utilisateur WHERE numero=?');
$res->execute([$numero]);
$res=$res->fetchColumn();

	$université=htmlspecialchars(trim($_POST['université']));
	$numero=htmlspecialchars(trim($_POST['numero']));
	$mdp=trim($_POST['mdp']);
	$confmdp=trim($_POST['confmdp']);
	$nom=htmlspecialchars(trim($_POST['nom']));
	$prenom=htmlspecialchars(trim($_POST['prenom']));
//pour la vérification du nom
	if(empty($nom)){
      $valide=false;
     echo "<center>Le nom ne peut pas être vide!";
     exit;
	}elseif(!preg_match('/^[a-zA-ZéèàùîïôöûüçÉÈÀÙÎÏÔÖÛÜÇ ]+$/u', $nom)){
    $valide=false;
    echo "<center>Le nom doit contenir uniquement des lettres et des espaces, pas de chiffres ni de caractères spéciaux !</center>";
    exit;
}elseif($nom != strip_tags($nom)){
		$valide=false;
		echo "<center>Le nom entrez est invalide!";
		exit;
	}elseif(mb_strlen($nom)<2){
		$valide=false;
		echo "<center>Le nom est trop court!";
		exit;
	}elseif(mb_strlen($nom)>12){
		$valide=false;
		echo "<center>Le nom est trop long!";
		exit;
	}else{

	// pour le prenom
    if(empty($prenom)){
      $valide=false;
     echo "<center>Le prénom est obligatoire!";
     exit;
	}elseif(!preg_match('/^[a-zA-ZéèàùîïôöûüêÊçÉÈÀÙÎÏÔÖÛÜÇ ]+$/u', $prenom)){
		$valide=false;
		echo "<center>Le prénom doit contenir que des lettres pas de chiffres et de caractère spéciaux!";
		exit;
	}elseif($prenom != strip_tags($prenom)){
		$valide=false;
		echo "<center>Le prénom entrez est invalide!";
		exit;
	}elseif(mb_strlen($prenom)<3){
		$valide=false;
		echo "<center>Le prénom est trop court!";
		exit;
	}elseif(mb_strlen($prenom)>16){
		$valide=false;
		echo "<center>Le prénom est trop long!";
		exit;
	}else{
     // pour l'université
		if(empty($université)){
      $valide=false;
     echo "<center>Veuillez sélectionner votre université.!";
     exit;
	}elseif(!in_array($université, ['Université Joseph Ki-Zerbo','Université Nazi Boni','Université Norbert Zongo','Université Thomas Sankara','Université Aube Nouvelle BOBO Dioulasso','Université Aube Nouvelle Ouaga'])){
		$valide=false;
		echo "<center>L'université entrez n'existe pas dans la base de donnée!";
		exit;
	}else{
        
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
	}elseif($res>0){
    $valide=false;
		echo "<center>Ce numéro de téléphone est déja associé à un autre compte!";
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
	if(empty($confmdp)){
      $valide=false;
     echo "<center>La confirmation du mot de passe est obligatoire!";
     exit;
	
	}elseif($mdp != $confmdp){
		$valide=false;
		echo "<center>Les deux mots de passe doivent être identique!";
		exit;
	}else{
		if($valide){
			$id_unique=bin2hex(random_bytes(12));
			$token=bin2hex(random_bytes(15));
			$mdp1=md5($mdp);
			$mdp=crypt($mdp1,"$6$");
			$nom=mb_strtoupper($nom,'UTF-8');
			$prenom=mb_strtoupper($prenom,'UTF-8');
			$ip=$_SERVER['REMOTE_ADDR'];
			$app=$_SERVER['HTTP_USER_AGENT'];
			$req=$db->prepare('INSERT INTO utilisateur(id_unique,token,nom,prenom,université,numero,mdp,date_ins,ip,app)VALUES(?,?,?,?,?,?,?,NOW(),?,?)');
			$req->execute([$id_unique,$token,$nom,$prenom,$université,$numero,$mdp,$ip,$app]);
			setcookie(md5('id_unique'),$id_unique,time()+(60*60*60*19),"/");
			setcookie(md5('token'),$token,time()+(60*60*60*19),"/");
			setcookie(md5('nom'),$nom,time()+(60*60*60*19),"/",false,true);
			setcookie(md5('prenom'),$prenom,time()+(60*60*60*19),"/",false,true);
			setcookie(md5('numero'),$numero,time()+(60*60*60*19),"/",false,true);
		$res=$db->prepare("SELECT * FROM utilisateur WHERE numero=? AND mdp=?");
$res->execute([$numero,$mdp]);
$res=$res->fetch();
if($res){
			$_SESSION['id_unique']=$res['id_unique'];
	    $_SESSION['token']=$res['token'];
	    $_SESSION['nom']=$res['nom'];
	    $_SESSION['prenom']=$res['prenom'];
	    $_SESSION['numero']=$res['numero'];
			echo "ok";
		}else{
			echo "ERREUR";
		}
		}
	}
	
	//pour le mot de passe	
	}

//fin pour le else du numéro
	}


		//fin pour le else du de l'université
	}
	//fin pour le else du prenom
	}
//fin pour le else du nom 
}









// la fin exclut les deux balise ferment
}
}
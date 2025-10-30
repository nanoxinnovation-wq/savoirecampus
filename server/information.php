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
	
	$filière=htmlspecialchars(trim($_POST['filière']));
	$niveau=htmlspecialchars(trim($_POST['niveau']));
	$activité=trim($_POST['activité']);
	
//pour la vérification de la filière
	if(empty($filière)){
      $valide=false;
     echo "<center>Veuillez sélectionner votre filière.!";
     exit;
	}elseif(!in_array($filière, ['Médecine','Pharmacie','Droit','Sciences économiques','Lettres modernes','Histoire et archéologie','Philosophie','Sociologie','Psychologie','Géographie','Biologie','Chimie','Physique','Mathématiques Physique Informatique','Administration et Assistance de Direction','Administration et Communication dEntreprise','Anthropologie','Mathématiques Physique Chimie Informatique','Droit','Économie','Électronique et Informatique Industrielle','Électrotechnique','Finances Comptabilité et Gestion dEntreprise','Génie Biologique','Science Biologique','Sciences économiques et gestion (SEG)','Informatique (ESI)','Génie civil/BTP','Génie électrique','Mathématiques, Physique, Chimie et Informatique (MPCI)','Sciences de la vie et de la terre (SVT)','Marketing','Techniques administratives','Sciences juridiques et politiques (SJP)','Assurance Banque Finances','Génie Industrielle et mécanique',
  "Licence Architecture",
  "Licence Génie civil et construction",
  "Licence Formulation et Management de la Qualité des Aliments",
  "Licence Bio Analyse et Assurance Qualité",
  "Licence Géologie Appliquée et Mines",
  "Licence Eau Hygiène et Assainissement",
  "Licence Agronomie – Production Végétale",
  "Licence Droit",
  "Licence Management International",
  "Licence Analyse Économique",
  "Licence Sociologie",
  "Licence Psychologie",
  "Licence Linguistique",
  "Licence Lettres Modernes",
  "Licence Études Anglophones",
  "Licence Communication",
  "Licence Assistanat de Direction Bilingue",
  // Filières ISIG/HT
  "Licence Technologie du Génie Informatique",
  "Licence Technologie des Réseaux et Systèmes",
  "Licence Génie Electrique",
  // Filières ISIG/BS
  "Licence Transport et Logistique",
  "Licence Marketing et Gestion Commerciale",
  "Licence Techniques Comptables et Financières",
  "Licence Gestion des Ressources Humaines",
  "Licence Gestion des Projets",
  "Licence Finance Banque",
  "Licence Banque Assurance","Licence Architecture",
  "Licence Génie civil et construction",
  "Licence Formulation et Management de la Qualité des Aliments",
  "Licence Bio Analyse et Assurance Qualité",
  "Licence Géologie Appliquée et Mines",
  "Licence Eau Hygiène et Assainissement",
  "Licence Agronomie – Production Végétale",
  "Licence Droit",
  "Licence Management International",
  "Licence Analyse Économique",
  "Licence Sociologie",
  "Licence Psychologie",
  "Licence Linguistique",
  "Licence Lettres Modernes",
  "Licence Études Anglophones",
  "Licence Communication",
  "Licence Assistanat de Direction Bilingue",

  // Filières ISIG/HT (Université Aube Nouvelle Ouaga)
  "Licence Technologie du Génie Informatique",
  "Licence Technologie des Réseaux et Systèmes",
  "Licence Génie Electrique",
  "Licence Maintenance Informatique et Réseaux",
  "Licence Intelligence Artificielle et Données Massives",
  "Licence Cybersécurité et Systèmes Embarqués",
  "Licence Génie Logiciel",
  "Licence Informatique Industrielle",
  "Licence Systèmes d’Information et Génie Logiciel"])){
		$valide=false;
		echo "<center>La filière choisie n'existe pas dans la base de donnée!";
		exit;
	}else{
      if(empty($niveau)){
      $valide=false;
     echo "<center>Veuillez sélectionner votre niveau d'étude!";
     exit;
	}elseif(!in_array($niveau, ['Première année licence','Deuxième année licence','Troisième année licence'])){
		$valide=false;
		echo "<center>Le niveau d'étude choisie n'existe pas dans la base de donnée!";
		exit;
	}else{
    if(empty($activité)){
      $valide=false;
     echo "<center>Veuillez sélectionner votre activité extract universitaire!";
     exit;
	}elseif(!in_array($activité, ['Freelance en graphisme','Création de sites web','Maintenance informatique','Montage vidéo','Rédaction de contenu','Community management','Cours particuliers en informatique','Formation en ligne (cours payants)','Vente de vêtements / friperie','Vente de téléphones ou accessoires','Revente de données mobiles / crédits','Vente de jus / snacks','Livraison à moto / coursier','Commerce en ligne (Facebook / WhatsApp)','Couture / retouche de vêtements','Coiffure / Tresses à domicile','Décoration événementielle','Cuisine à emporter / traiteur','Photographie événementielle','Cours particuliers à domicile','Aide à la rédaction de mémoires','Traduction de documents','Trading / crypto-monnaies','Affiliation / marketing d’influence','Création de contenu monétisé (YouTube, TikTok)','autre'])){
		$valide=false;
		echo "<center>L'activité choisie n'existe pas dans la base de donnée!";
		exit;
	}else{

		if($valide){
			$req=$db->prepare('UPDATE utilisateur SET filière=?,niveau=?,activité=? WHERE id_unique=?');
			$req->execute([$filière,$niveau,$activité,$_SESSION['id_unique']]);
			echo "ok";
		}
	}


		//fin de else du niveau
	}


		// fin du else de la filière
	}









// la fin exclut les deux balise ferment
}
}
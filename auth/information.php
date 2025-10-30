<?php 
require('../server/db.php');
if(!isset($_SESSION['id_unique'])){
  header('location:index');
  exit;
}
$res1=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
$res1->execute([$_SESSION['id_unique'],$_SESSION['token']]);
$res1=$res1->fetch();

if(empty($res1['filière']) || empty($res1['activité'])){
  
}else{
  header('location:../Campus/home');
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SavoirsCampus</title>

  <!-- favicon -->
  <link rel="shortcut icon" href="../logo/logo1.png" type="image/x-icon">

  <!-- bootstrap -->
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <!-- swiper -->
  <link rel="stylesheet" href="../assets/css/swiper-bundle.min.css">

  <!-- datepicker -->
  <link rel="stylesheet" href="../assets/css/jquery.datetimepicker.css">

  <!-- jquery ui -->
  <link rel="stylesheet" href="../assets/css/jquery-ui.min.css">

  <!-- common -->
  <link rel="stylesheet" href="../assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="../assets/css/animations.css">

  <!-- welcome -->
  <link rel="stylesheet" href="../assets/css/welcome.css">

  <!-- auth -->
  <link rel="stylesheet" href="../assets/css/auth.css">
  <style type="text/css">
    /* Vous pouvez ajouter vos styles personnalisés ici */
  </style>
  <script>
  

 
    
</script>
</head>
<body class="scrollbar-hidden">
  <main>
    <!-- signin-email start -->
    <section class="auth signin-email">
      <div class="page-title"></div>
  
      <div class="heading">
        <h2>Complétez ces informations avant de continuer</h2>
<p>Veuillez remplir tous les champs avec des informations correctes pour poursuivre.</p>

      </div>
      <div class="auth-form">
        <form action="#">
          <div class="d-flex flex-column gap-16">
             <div >
              <label for="prenom">Filière</label>
              <?php 
$req=$db->prepare("SELECT * FROM utilisateur WHERE id_unique=?");
$req->execute([$_SESSION['id_unique']]);
$req=$req->fetch();
if($req['université']=="Université Joseph Ki-Zerbo"){  ?>
              <select type="text" id="filière" class="input-field d-block">
                  <option value="">-- Sélectionnez votre filière --</option>


  <optgroup label="Université Joseph Ki-Zerbo">
    <option value="Médecine">Médecine</option>
    <option value="Pharmacie">Pharmacie</option>
    <option value="Droit">Droit</option>
    <option value="Sciences économiques">Sciences économiques</option>
    <option value="Lettres modernes">Lettres modernes</option>
    <option value="Histoire et archéologie">Histoire et archéologie</option>
    <option value="Philosophie">Philosophie</option>
    <option value="Sociologie">Sociologie</option>
    <option value="Psychologie">Psychologie</option>
    <option value="Géographie">Géographie</option>
    <option value="Biologie">Biologie</option>
    <option value="Chimie">Chimie</option>
    <option value="Mathématiques Physique Informatique">Mathématiques Physique Informatique</option>
   
  </optgroup></select>
<?php }elseif($req['université']=='Université Nazi Boni'){ ?>
  <select type="text" id="filière" class="input-field d-block">
    <option value="">-- Sélectionnez votre filière --</option>
  <optgroup label="Université Nazi Boni">
    <option value="Anthropologie">Anthropologie</option>
     <option value="Assurance Banque Finances">Assurance Banque Financess (ABF)</option>
      <option value="Génie Industrielle et mécanique">Génie Industrielle et mécanique (GIM)</option>
    <option value="Informatique (ESI)">Informatique (ESI)</option>
    <option value="Médecine">Médecine</option>
     <option value="Génie civil/BTP">Génie civil/BTP</option>
    <option value="Génie électrique">Génie électrique</option>
    <option value="Lettres modernes">Lettres modernes</option>
    <option value="Histoire et archéologie">Histoire et archéologie</option>
    <option value="Sciences économiques et gestion (SEG)">Sciences économiques et gestion (SEG)</option>
    <option value="Mathématiques Physique Chimie Informatique">Mathématiques Physique Chimie Informatique (MPCI)</option>
    <option value="Droit">Droit</option>
    <option value="Économie">Économie</option>
    <option value="Électronique et Informatique Industrielle">Électronique et Informatique Industrielle</option>
    <option value="Électrotechnique">Électrotechnique</option>
    <option value="Finances Comptabilité et Gestion dEntreprise">Finances Comptabilité et Gestion d'Entreprise</option>
    <option value="Génie Biologique">Génie Biologique</option>
    <option value="Science Biologique">Science Biologique</option>
  </optgroup></select>
<?php }elseif($req['université']=='Université Norbert Zongo'){ ?>
  <select type="text" id="filière" class="input-field d-block">
    <option value="">-- Sélectionnez votre filière --</option>
  <optgroup label="Université Norbert Zongo">
    <option value="Sciences économiques et gestion (SEG)">Sciences économiques et gestion (SEG)</option>
    <option value="Mathématiques, Physique, Chimie et Informatique (MPCI)">Mathématiques, Physique, Chimie et Informatique (MPCI)</option>
    <option value="Sciences de la vie et de la terre (SVT)">Sciences de la vie et de la terre</option>
    <option value="Génie civil/BTP">Génie civil/BTP</option>
    <option value="Génie électrique">Génie électrique</option>
    <option value="Marketing">Marketing</option>
    <option value="Techniques administratives">Techniques administratives</option>
  </optgroup></select>
<?php }elseif($req['université']=='Université Thomas Sankara'){ ?>
  <select type="text" id="filière" class="input-field d-block">
    <option value="">-- Sélectionnez votre filière --</option>
  <optgroup label="Université Thomas Sankara">
    <option value="Sciences économiques et gestion (SEG)">Sciences économiques et gestion (SEG)</option>
    <option value="Sciences juridiques et politiques (SJP)">Sciences juridiques et politiques (SJP)</option>
    <option value="Planification et gestion des structures éducatives">Planification et gestion des structures éducatives</option>
  </optgroup></select>
<?php }elseif($req['université']=='Université Aube Nouvelle BOBO Dioulasso'){ ?>
  <select type="text" id="filière" class="input-field d-block">
    <option value="Licence Architecture">Licence Architecture</option>
  <option value="Licence Génie civil et construction">Licence Génie civil et construction</option>
  <option value="Licence Formulation et Management de la Qualité des Aliments">Licence Formulation et Management de la Qualité des Aliments</option>
  <option value="Licence Bio Analyse et Assurance Qualité">Licence Bio Analyse et Assurance Qualité</option>
  <option value="Licence Géologie Appliquée et Mines">Licence Géologie Appliquée et Mines</option>
  <option value="Licence Eau Hygiène et Assainissement">Licence Eau Hygiène et Assainissement</option>
  <option value="Licence Agronomie – Production Végétale">Licence Agronomie – Production Végétale</option>
  <option value="Licence Droit">Licence Droit</option>
  <option value="Licence Management International">Licence Management International</option>
  <option value="Licence Analyse Économique">Licence Analyse Économique</option>
  <option value="Licence Sociologie">Licence Sociologie</option>
  <option value="Licence Psychologie">Licence Psychologie</option>
  <option value="Licence Linguistique">Licence Linguistique</option>
  <option value="Licence Lettres Modernes">Licence Lettres Modernes</option>
  <option value="Licence Études Anglophones">Licence Études Anglophones</option>
  <option value="Licence Communication">Licence Communication</option>
  <option value="Licence Assistanat de Direction Bilingue">Licence Assistanat de Direction Bilingue</option>
  <!-- Filières ISIG/HT -->
  <option value="Licence Technologie du Génie Informatique">Licence Technologie du Génie Informatique</option>
  <option value="Licence Technologie des Réseaux et Systèmes">Licence Technologie des Réseaux et Systèmes</option>
  <option value="Licence Génie Electrique">Licence Génie Electrique</option>
  <!-- Filières ISIG/BS -->
  <option value="Licence Transport et Logistique">Licence Transport et Logistique</option>
  <option value="Licence Marketing et Gestion Commerciale">Licence Marketing et Gestion Commerciale</option>
  <option value="Licence Techniques Comptables et Financières">Licence Techniques Comptables et Financières</option>
  <option value="Licence Gestion des Ressources Humaines">Licence Gestion des Ressources Humaines</option>
  <option value="Licence Gestion des Projets">Licence Gestion des Projets</option>
  <option value="Licence Finance Banque">Licence Finance Banque</option>
  <option value="Licence Banque Assurance">Licence Banque Assurance</option>
  </select>
  
  <?php }elseif($req['université']=='Université Aube Nouvelle Ouaga'){ ?>
  <select type="text" id="filière" class="input-field d-block">
     <!-- Filières générales -->
  <option value="Licence Architecture">Licence Architecture</option>
  <option value="Licence Génie civil et construction">Licence Génie civil et construction</option>
  <option value="Licence Formulation et Management de la Qualité des Aliments">Licence Formulation et Management de la Qualité des Aliments</option>
  <option value="Licence Bio Analyse et Assurance Qualité">Licence Bio Analyse et Assurance Qualité</option>
  <option value="Licence Géologie Appliquée et Mines">Licence Géologie Appliquée et Mines</option>
  <option value="Licence Eau Hygiène et Assainissement">Licence Eau Hygiène et Assainissement</option>
  <option value="Licence Agronomie – Production Végétale">Licence Agronomie – Production Végétale</option>
  <option value="Licence Droit">Licence Droit</option>
  <option value="Licence Management International">Licence Management International</option>
  <option value="Licence Analyse Économique">Licence Analyse Économique</option>
  <option value="Licence Sociologie">Licence Sociologie</option>
  <option value="Licence Psychologie">Licence Psychologie</option>
  <option value="Licence Linguistique">Licence Linguistique</option>
  <option value="Licence Lettres Modernes">Licence Lettres Modernes</option>
  <option value="Licence Études Anglophones">Licence Études Anglophones</option>
  <option value="Licence Communication">Licence Communication</option>
  <option value="Licence Assistanat de Direction Bilingue">Licence Assistanat de Direction Bilingue</option>

  <!-- Filières ISIG/HT Aube Nouvelle Ouaga -->
  <option value="Licence Technologie du Génie Informatique">Licence Technologie du Génie Informatique</option>
  <option value="Licence Technologie des Réseaux et Systèmes">Licence Technologie des Réseaux et Systèmes</option>
  <option value="Licence Génie Electrique">Licence Génie Electrique</option>
  <option value="Licence Maintenance Informatique et Réseaux">Licence Maintenance Informatique et Réseaux</option>
  <option value="Licence Intelligence Artificielle et Données Massives">Licence Intelligence Artificielle et Données Massives</option>
  <option value="Licence Cybersécurité et Systèmes Embarqués">Licence Cybersécurité et Systèmes Embarqués</option>
  <option value="Licence Génie Logiciel">Licence Génie Logiciel</option>
  <option value="Licence Informatique Industrielle">Licence Informatique Industrielle</option>
  <option value="Licence Systèmes d’Information et Génie Logiciel">Licence Systèmes d’Information et Génie Logiciel</option>
  </select>
<?php } ?>
              </select>
              <strong id="fil" style="color:red;font-weight: bold;"></strong>
            </div>
            <div>
              <label for="université">Niveau d'étude</label>
              <select id="niveau" class="input-field d-block">
                <option value="">Choisissez votre niveau d'étude</option>
                <option value="Première année licence">Première année licence</option>
                <option value="Deuxième année licence">Deuxième année licence</option>
                <option value="Troisième année licence">Troisième année licence</option>
              </select>
              <strong id="niv" style="color:red;font-weight: bold;"></strong>
            </div>
            
            <div >
              <label for="activité">Quelle activité extra-scolaire fait vous? </label>
              <select  id="activité" placeholder="Entrez votre numéro de téléphone" class="input-field d-block">
                <option value="">-- Sélectionnez une activité rémunératrice --</option>

  <optgroup label="Services numériques">
    <option value="Freelance en graphisme">Freelance en graphisme (logos, affiches...)</option>
    <option value="Création de sites web">Création de sites web</option>
    <option value="Maintenance informatique">Maintenance informatique</option>
    <option value="Montage vidéo">Montage vidéo (TikTok, YouTube...)</option>
    <option value="Rédaction de contenu">Rédaction de contenu (blogs, pages Facebook...)</option>
    <option value="Community management">Community management (gestion de pages Facebook/Instagram)</option>
    <option value="Cours particuliers en informatique">Cours particuliers en informatique</option>
    <option value="Formation en ligne (cours payants)">Formation en ligne (cours payants)</option>
  </optgroup>

  <optgroup label="Commerce et petits business">
    <option value="Vente de vêtements / friperie">Vente de vêtements / friperie</option>
    <option value="Vente de téléphones ou accessoires">Vente de téléphones ou accessoires</option>
    <option value="Revente de données mobiles / crédits">Revente de données mobiles / crédits</option>
    <option value="Vente de jus / snacks">Vente de jus / snacks (pause-café, campus...)</option>
    <option value="Livraison à moto / coursier">Livraison à moto / coursier</option>
    <option value="Commerce en ligne (Facebook / WhatsApp)">Commerce en ligne (Facebook / WhatsApp)</option>
  </optgroup>

  <optgroup label="Artisanat et services manuels">
    <option value="Couture / retouche de vêtements">Couture / retouche de vêtements</option>
    <option value="Coiffure / Tresses à domicile">Coiffure / Tresses à domicile</option>
    <option value="Décoration événementielle">Décoration événementielle (mariages, baptêmes...)</option>
    <option value="Cuisine à emporter / traiteur">Cuisine à emporter / traiteur</option>
    <option value="Photographie événementielle">Photographie événementielle</option>
  </optgroup>

  <optgroup label="Formations & transmission de savoirs">
    <option value="Cours particuliers à domicile">Cours particuliers à domicile</option>
    <option value="Aide à la rédaction de mémoires">Aide à la rédaction de mémoires / rapports</option>
    <option value="Traduction de documents">Traduction de documents (FR-EN)</option>
  </optgroup>

  <optgroup label="Digital & crypto (avec prudence)">
    <option value="Trading / crypto-monnaies">Trading / crypto-monnaies</option>
    <option value="Affiliation / marketing d’influence">Affiliation / marketing d’influence</option>
    <option value="Création de contenu monétisé (YouTube, TikTok)">Création de contenu monétisé (YouTube, TikTok)</option>
    <option value="autre">Autre</option>
  </optgroup>
              </select>
              <strong id="act" style="color:red;font-weight: bold;"></strong>
            </div>
            
            
         <div id="bouton">
                    <a href="#" onclick="valide()" class="btn-primary">M'inscrire</a>
          </div>
          <div id="bouton1" style="display:none;">
                    <a  class="btn-primary">Vérification en cour..</a>
          </div>

  
        
      </div>
    </section>
    <!-- signin-email end -->
  </main>
  <center>
    <footer>
      &copy; 2025 JCDIGIT - Tous droits réservés
    </footer>
  </center>

 <!-- Bouton pour ouvrir le modal -->

<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Félicitation, tout est bien rempli !</h4>
    <img src="../logo/logo2.png" alt="Icône déverrouillée" style="color:green;" width="100" height="100">
    
  </div>
</div>



  <!-- Script AJAX et autres scripts -->
  <script type="text/javascript">
    // Vous pouvez conserver ou adapter cette fonction pour envoyer les données d'inscription au back-end
    function valide(){
      var filière = document.getElementById('filière').value;
      var niveau = document.getElementById('niveau').value;
      var activité = document.getElementById('activité').value;
      
      var xhr = new XMLHttpRequest();
      xhr.open("POST", '../server/information', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
          var error = xhr.responseText;
          console.log(xhr.responseText)
          //pour le champs filière
          if(error === "<center>Veuillez sélectionner votre filière.!"||error==="<center>La filière choisie n'existe pas dans la base de donnée!" ){
            var nom = document.querySelector("#filière");
            var no = document.querySelector("#fil");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
          }

          // pour le champs niveau
          if(error === "<center>Veuillez sélectionner votre niveau d'étude!"||error==="<center>Le niveau d'étude choisie n'existe pas dans la base de donnée!" ){
            var nom = document.querySelector("#niveau");
            var no = document.querySelector("#niv");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
          }
         
          // pour l'activité

          if(error === "<center>Veuillez sélectionner votre activité extract universitaire!"||error==="<center>L'activité choisie n'existe pas dans la base de donnée!" ){
            var nom = document.querySelector("#activité");
            var no = document.querySelector("#act");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
          }

         
          

         

         

          if(error==="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
            setTimeout(()=>{
              location.href='../Campus/home';
            },3000)
          }
        }
      }
      var data = 'filière=' + encodeURIComponent(filière) +
                 "&niveau=" + encodeURIComponent(niveau) +
                 "&activité=" + encodeURIComponent(activité);
                
      xhr.send(data);
  

      setTimeout(()=>{
        var nom = document.querySelector("#filière");
        var no = document.querySelector("#fil");
        nom.style.border = "";
        no.innerHTML = "";
        document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';
      },4000)

      setTimeout(()=>{
        var nom = document.querySelector("#niveau");
        var no = document.querySelector("#niv");
        nom.style.border = "";
        no.innerHTML = "";
      },4000)

      setTimeout(()=>{
        var nom = document.querySelector("#activité");
        var no = document.querySelector("#act");
        nom.style.border = "";
        no.innerHTML = "";
      },4000)
      

      
    }

    
  </script>
  

  <!-- jquery -->
  <script src="../assets/js/jquery-3.6.1.min.js"></script>
  <!-- bootstrap -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <!-- jquery ui -->
  <script src="../assets/js/jquery-ui.js"></script>
  <!-- mixitup -->
  <script src="../assets/js/mixitup.min.js"></script>
  
  <!-- swiper -->
  <script src="../assets/js/swiper-bundle.min.js"></script>
  <!-- datepicker -->
  <script src="../assets/js/jquery.datetimepicker.full.js"></script>
</body>
</html>

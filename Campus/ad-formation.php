<?php 
require('../server/index.php');


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>SavoireCampus</title>

  <!-- favicon -->
  <link rel="shortcut icon" href="../logo/logo1.png" type="image/x-icon">

  <!-- bootstrap -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">

  <!-- swiper -->
  <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">

  <!-- datepicker -->
  <link rel="stylesheet" href="assets/css/jquery.datetimepicker.css">

  <!-- jquery ui -->
  <link rel="stylesheet" href="assets/css/jquery-ui.min.css">

  <!-- date-time-picker -->
  <link rel="stylesheet" href="assets/css/datetimepicker.css">

  <!-- common -->
  <link rel="stylesheet" href="assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="assets/css/animations.css">

  <!-- welcome -->
  <link rel="stylesheet" href="assets/css/welcome.css">

  <!-- profile -->
  <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body class="scrollbar-hidden">
 

  <main>
    <!-- page-title -->
    <div class="page-title">
      <a href="admin">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Publication d'une formation</h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        <div class="mb-24">
  <label>Nom</label>
  <input type="text" id="nom" placeholder="Entrez le nom de la formation" class="input-field">
  <strong id="no" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Université</label>
  <div class="position-relative">
    <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
    <select class="input-field" id="université">
      <option value="">Choisissez une université</option>
      <option value="Université Joseph Ki-Zerbo">Université Joseph Ki-Zerbo</option>
      <option value="Université Nazi Boni">Université Nazi Boni</option>
      <option value="Université Norbert Zongo">Université Norbert Zongo</option>
      <option value="Université Thomas Sankara">Université Thomas Sankara</option>
      <option value="Université Aube Nouvelle BOBO Dioulasso">Université Aube Nouvelle BOBO Dioulasso</option>
      <option value="Université Aube Nouvelle Ouaga">Université Aube Nouvelle Ouaga</option>
    </select>
    <strong id="un" style="color:red;font-weight: bold;"></strong>
  </div>
</div>

<div class="mb-24">
  <label>Filière</label>
  <div class="position-relative">
    <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
    <select class="input-field" id="filière">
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
   
  </optgroup>
              <optgroup label="Université Nazi Boni">
    <option value="Anthropologie">Anthropologie</option>
    <option value="Informatique (ESI)">Informatique (ESI)</option>
     <option value="Génie civil/BTP">Génie civil/BTP</option>
    <option value="Génie électrique">Génie électrique</option>
    <option value="Sciences économiques et gestion (SEG)">Sciences économiques et gestion (SEG)</option>
    <option value="Mathématiques Physique Chimie Informatique">Mathématiques Physique Chimie Informatique (MPCI)</option>
    <option value="Droit">Droit</option>
    <option value="Économie">Économie</option>
    <option value="Électronique et Informatique Industrielle">Électronique et Informatique Industrielle</option>
    <option value="Électrotechnique">Électrotechnique</option>
    <option value="Finances Comptabilité et Gestion dEntreprise">Finances Comptabilité et Gestion d'Entreprise</option>
    <option value="Génie Biologique">Génie Biologique</option>
    <option value="Science Biologique">Science Biologique</option>
  </optgroup>

  <optgroup label="Université Norbert Zongo">
    <option value="Sciences économiques et gestion (SEG)">Sciences économiques et gestion (SEG)</option>
    <option value="Mathématiques, Physique, Chimie et Informatique (MPCI)">Mathématiques, Physique, Chimie et Informatique (MPCI)</option>
    <option value="Sciences de la vie et de la terre (SVT)">Sciences de la vie et de la terre</option>
    <option value="Génie civil/BTP">Génie civil/BTP</option>
    <option value="Génie électrique">Génie électrique</option>
    <option value="Marketing">Marketing</option>
    <option value="Techniques administratives">Techniques administratives</option>
  </optgroup>

  <optgroup label="Université Thomas Sankara">
    <option value="Sciences économiques et gestion (SEG)">Sciences économiques et gestion (SEG)</option>
    <option value="Sciences juridiques et politiques (SJP)">Sciences juridiques et politiques (SJP)</option>
    <option value="Planification et gestion des structures éducatives">Planification et gestion des structures éducatives</option>
  </optgroup>
  
   <optgroup label="Université Aube Nouvelle BOBO/OUAGA">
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
  </optgroup>
           </select>
    <strong id="fi" style="color:red;font-weight: bold;"></strong>
  </div>
</div>

<div class="mb-24">
  <label>Type de formation</label>
  <div class="position-relative">
    <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
    <select class="input-field" id="niveau">
      <option value="">Choisissez le type de formation</option>
      <option value="Gratuite">Gratuit</option>
      <option value="Payante">Payant</option>
    </select>
    <strong id="ni" style="color:red;font-weight: bold;"></strong>
  </div>
</div>

<div class="mb-24">
  <label>Prix</label>
  <input type="number" class="input-field" id="prix" placeholder="Laissez vide si la formation est gratuite">
  <strong id="pr" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Lieu de la formation</label>
  <input type="text" class="input-field" id="lieu" placeholder="Entrez le lieu où se tiendra la formation">
  <strong id="li" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Contenu</label>
  <textarea cols="9" class="input-field" id="contenu" placeholder="Décrivez le but de la formation ainsi que vos objectifs"></textarea>
  <strong id="co" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Date de début</label>
  <input type="date" class="input-field" id="date1" placeholder="Date de début de la formation">
  <strong id="da1" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Heure de la formation</label>
  <input type="time" class="input-field" id="heure" placeholder="Heure de début de la formation">
  <strong id="he" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Date de fin</label>
  <input type="date" class="input-field" id="date2" placeholder="Date de fin de la formation">
  <strong id="da2" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label>Photo ou affiche publicitaire</label>
  <input type="file" id="fichier" class="input-field">
  <strong id="fil" style="color:red;font-weight: bold;"></strong>
</div>
        <div id="bouton">
                    <a href="#" onclick="valide()" class="btn-primary">Publier</a>
          </div>
          <div id="bouton1" style="display:none;">
                    <a  class="btn-primary">Vérification en cour..</a>
          </div>
      </form>
    </section>
    <!-- add-address end -->
  </main>
  <center>
    <footer>
      &copy; 2025 JCDIGIT - Tous droits réservés
    </footer>
  </center>

 <!-- Bouton pour ouvrir le modal -->


<!-- Modal personnalisé (non Bootstrap) -->
<!-- Modal -->
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Publication réussie ! 😊 Merci. Vous recevrez un SMS de confirmation une fois la vérification terminée.</h4>
<img src="../logo/logo2.png" alt="Icône de confirmation" width="100" height="100">

    
  </div>
</div>

<script type="text/javascript">
  
  function valide(){
    var nom=document.getElementById('nom').value
    var niveau=document.getElementById('niveau').value
    var prix=document.getElementById('prix').value
    var contenu=document.getElementById('contenu').value
    var date1=document.getElementById('date1').value
    var heure=document.getElementById('heure').value
    var date2=document.getElementById('date2').value
    var lieu=document.getElementById('lieu').value
    var université=document.getElementById('université').value
    var filière=document.getElementById('filière').value
    var fichier=document.getElementById('fichier').files[0]
    const formData= new FormData();
    formData.append("fichier",fichier);
    formData.append("filière",filière);
    formData.append("nom",nom);
    formData.append("niveau",niveau);
    formData.append("université",université);
    formData.append("prix",prix);
    formData.append("contenu",contenu);
    formData.append("date1",date1);
    formData.append("date2",date2);
    formData.append("heure",heure);
    formData.append("lieu",lieu);
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-fomation',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()

            if(error=="<center>Veuillez entrer le nom de la formation.</center>"||error=="<center>Le nom saisi est trop court ou incorrect.</center>"){
              document.getElementById('nom').style.borderColor='red';
              document.getElementById('no').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }


             if(error=="<center>Veuillez choisir une université.</center>"){
              document.getElementById('université').style.borderColor='red';
              document.getElementById('un').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }


             if(error=="<center>Veuillez saisir la date de début de la formation.</center>"){
              document.getElementById('date1').style.borderColor='red';
              document.getElementById('da1').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

            if(error=="<center>Veuillez indiquer l’heure de début de la formation.</center>"){
              document.getElementById('heure').style.borderColor='red';
              document.getElementById('he').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

            if(error=="<center>Veuillez saisir la date de fin de la formation.</center>"){
              document.getElementById('date2').style.borderColor='red';
              document.getElementById('da2').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez fournir une description claire de la formation.</center>"){
              document.getElementById('contenu').style.borderColor='red';
              document.getElementById('co').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            } 
            if(error=="<center>Veuillez indiquer le lieu où se tiendra la formation.</center>"){
              document.getElementById('lieu').style.borderColor='red';
              document.getElementById('li').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }   
  

            if(error=="<center>Veuillez choisir le type de formation"){
              document.getElementById('niveau').style.borderColor='red';
              document.getElementById('ni').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Erreur l'or du transfère du fichier"||error=="<center>L'extension de image est invalide"||error=="<center>Veuillez choisir une image"){
              document.getElementById('fichier').style.borderColor='red';
              document.getElementById('fil').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

        if(error==="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
            setTimeout(()=>{
              location.href='ad-formation';
            },2000)
          }
      }
    }

    
    xhr.send(formData);
    

    setTimeout(function(){
         document.getElementById('nom').style.borderColor='';
     document.getElementById('no').innerHTML='';
      document.getElementById('bouton').style.display='';
     document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('université').style.borderColor='';
     document.getElementById('un').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('filière').style.borderColor='';
     document.getElementById('fi').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('niveau').style.borderColor='';
     document.getElementById('ni').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('fichier').style.borderColor='';
     document.getElementById('fil').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('contenu').style.borderColor='';
     document.getElementById('co').innerHTML='';
      document.getElementById('bouton').style.display='';
     document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('date1').style.borderColor='';
     document.getElementById('da1').innerHTML='';
      document.getElementById('bouton').style.display='';
     document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('date2').style.borderColor='';
     document.getElementById('da2').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('heure').style.borderColor='';
     document.getElementById('he').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('lieu').style.borderColor='';
     document.getElementById('li').innerHTML='';
      document.getElementById('bouton').style.display='';
    document.getElementById('bouton1').style.display='none';
    },3000)
  
  }
</script>
  <!-- jquery -->
  <script src="assets/js/jquery-3.6.1.min.js"></script>

  <!-- bootstrap -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!-- jquery ui -->
  <script src="assets/js/jquery-ui.js"></script>

  <!-- mixitup -->
  <script src="assets/js/mixitup.min.js"></script>

  <!-- swiper -->
  <script src="assets/js/swiper-bundle.min.js"></script>

  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>

  <!-- script -->
  <script src="assets/js/script.js"></script>
</body>
</html>
<?php 
require('../server/index.php');
if($res['role'] != 1){
  header('location:paramètre');
  exit;
}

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
      <h3 class="main-title">Publication des Ancien devoir</h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        <div class="mb-24">
          <label>nom</label>
          <input type="text" id="nom" placeholder="Enter du document" class="input-field">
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
 <option value="Assurance Banque Finances">Assurance Banque Financess (ABF)</option>
      <option value="Génie Industrielle et mécanique ">Génie Industrielle et mécanique (GIM)</option>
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
            </select>
            <strong id="fi" style="color:red;font-weight: bold;"></strong>
          </div>
        </div>
        <div class="mb-24">
          <label>Session</label>
          <div class="position-relative">
            <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
            <select class="input-field" id="session">
              <option value="">Choisissez la Session du sujet</option>
                <option value="S1,Session Normale">S1,Session Normale</option>
                <option value="S1,Session de Rattrapage">S1,Session de Rattrapage</option>
                <option value="S2,Session Normale">S2,Session Normale</option>
                <option value="S2,Session de Rattrapage">S2,Session de Rattrapage</option>
                <option value="S3,Session Normale">S3,Session Normale</option>
                <option value="S3,Session de Rattrapage">S3,Session de Rattrapage</option>
                <option value="S4,Session Normale">S4,Session Normale</option>
                <option value="S4,Session de Rattrapage">S4,Session de Rattrapage</option>
            </select>
            <strong id="se" style="color:red;font-weight: bold;"></strong>
          </div>
          
          <div class="mb-24">
          <label>Correction</label>
          <div class="position-relative">
            <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
            <select class="input-field" id="correction">
              <option value="">Choisissez la Session du sujet</option>
                <option value="disponible">disponible</option>
                <option value="indisponible">indisponible</option>
                
            </select>
            <strong id="co" style="color:red;font-weight: bold;"></strong>
          </div>
        </div>

        <div class="mb-24">
          <label>Niveau d'étude</label>
          <div class="position-relative">
            <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
            <select class="input-field" id="niveau">
                <option value="">Choisissez le niveau d'étude</option>
                <option value="Première année licence">Première année licence</option>
                <option value="Deuxième année licence">Deuxième année licence</option>
             <option value="Troisième année licence">Troisième année licence</option>
            </select>
            <strong id="ni" style="color:red;font-weight: bold;"></strong>
          </div>
        </div>
        <div class="mb-24">
          <label>Fichier</label>
          <input type="file" id="fichier" placeholder="Enter Zip Code" class="input-field">
          <strong id="fil" style="color:red;font-weight: bold;"></strong>
        </div>
       
        <div class="pay-btn mt-64">
        <button type="button" onclick="valide()" class="btn-primary" data-bs-toggle="modal" data-bs-target="#orderSuccessModal">Publier</button>
      </div>
      </form>
    </section>
    <!-- add-address end -->
  </main>
  <center>
    <footer>
      &copy; 2025 Soufi-ragui - Tous droits réservés
    </footer>
  </center>

 <!-- Bouton pour ouvrir le modal -->


<!-- Modal personnalisé (non Bootstrap) -->
<!-- Modal -->
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Publication réussie ! Merci 😊</h4>
    <img src="../logo/logo2.png" alt="Icône déverrouillée" style="color:green;" width="100" height="100">
    
  </div>
</div>

<script type="text/javascript">
  
  function valide(){
    var nom=document.getElementById('nom').value
    var niveau=document.getElementById('niveau').value
    var session=document.getElementById('session').value
    var université=document.getElementById('université').value
    var correction=document.getElementById('correction').value
    var filière=document.getElementById('filière').value
    var fichier=document.getElementById('fichier').files[0]
    const formData= new FormData();
    formData.append("fichier",fichier);
    formData.append("filière",filière);
    formData.append("nom",nom);
    formData.append("niveau",niveau);
    formData.append("correction",correction);
    formData.append("session",session);
    formData.append("université",université);

    
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-devoir',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()

            if(error=="<center>Veuillez entrez un nom"||error=="<center>Le nom entrez est incorrect"){
              document.getElementById('nom').style.borderColor='red';
              document.getElementById('no').innerHTML=error;
            }


             if(error=="<center>Veuillez choisir l'université"){
              document.getElementById('université').style.borderColor='red';
              document.getElementById('un').innerHTML=error;
            }

            if(error=="<center>Veuillez choisir la session de composition du sujet"){
              document.getElementById('session').style.borderColor='red';
              document.getElementById('se').innerHTML=error;
            }


             if(error=="<center>Veuillez choisir la filière"){
              document.getElementById('filière').style.borderColor='red';
              document.getElementById('fi').innerHTML=error;
            }

            if(error=="<center>Veuillez choisir le niveau d'étude"){
              document.getElementById('niveau').style.borderColor='red';
              document.getElementById('ni').innerHTML=error;
            }

             if(error=="<center>Erreur l'or du transfère du fichier"||error=="<center>L'extension de l'une des deux image est invalide"||error=="<center>Veuillez renseigné un fichier"){
              document.getElementById('fichier').style.borderColor='red';
              document.getElementById('fil').innerHTML=error;
            }

            if(error=="<center>Ce champs est obligatoire"){
              document.getElementById('correction').style.borderColor='red';
              document.getElementById('co').innerHTML=error;
            }

        if(error=="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            setTimeout(()=>{
              location.href='ad-devoir';
            },3000)    
        }
      }
    }

    
    xhr.send(formData);
    

    setTimeout(function(){
         document.getElementById('nom').style.borderColor='';
     document.getElementById('no').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('université').style.borderColor='';
     document.getElementById('un').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('correction').style.borderColor='';
     document.getElementById('co').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('filière').style.borderColor='';
     document.getElementById('fi').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('niveau').style.borderColor='';
     document.getElementById('ni').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('session').style.borderColor='';
     document.getElementById('se').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('fichier').style.borderColor='';
     document.getElementById('fil').innerHTML='';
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
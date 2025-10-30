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
      <h3 class="main-title">Publication de jobs </h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        <div class="mb-24">
          <label>nom du travail</label>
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
          <label>Contenu</label>
          <div class="position-relative">
            <textarea cols="6" class="input-field" id="contenu">

            </textarea>
            <strong id="co" style="color:red;font-weight: bold;"></strong>
          </div>
        </div>
        <div class="mb-24">
          <label>Numéro de l'employeur</label>
          <input type="number" id="numero" placeholder="Enter le numero de l'employeur" class="input-field">
          <strong id="nu" style="color:red;font-weight: bold;"></strong>
        </div>

        <div class="mb-24">
          <label>Salaire</label>
          <input type="number" id="salaire" placeholder="a laissez vide s'il n'y pas de salaire" class="input-field">
        </div>
        <div class="mb-24">
          <label>lieu</label>
          <input type="text" id="lieu" placeholder="Enter l'empplacement de l'entreprise " class="input-field">
          <strong id="li" style="color:red;font-weight: bold;"></strong>
        </div>

        <div class="mb-24">
          <label>Condition à respecté</label>
          <div class="position-relative">
            <textarea cols="6" class="input-field" id="condition">

            </textarea>
            <strong id="co1" style="color:red;font-weight: bold;"></strong>
          </div>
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
    var salaire=document.getElementById('salaire').value
    var lieu=document.getElementById('lieu').value
    var condition=document.getElementById('condition').value
    var contenu=document.getElementById('contenu').value
    var université=document.getElementById('université').value
    var numero=document.getElementById('numero').value
    const formData= new FormData();
    formData.append("numero",numero);
    formData.append("condition",condition);
    formData.append("salaire",salaire);
    formData.append("lieu",lieu);
    formData.append("nom",nom);
    formData.append("contenu",contenu);
    formData.append("université",université);

    
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-jobs',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()

            if(error=="<center>Veuillez le nom du jobs.</center>"|| error=="<center>Le nom saisi est incorrect.</center>"){
              document.getElementById('nom').style.borderColor='red';
              document.getElementById('no').innerHTML=error;
            }


             if(error=="<center>Veuillez sélectionner l'université ciblé.</center>"){
              document.getElementById('université').style.borderColor='red';
              document.getElementById('un').innerHTML=error;
            }


             if(error=="<center>Ce champ ne doit pas être vide.</center>"){
              document.getElementById('contenu').style.borderColor='red';
              document.getElementById('co').innerHTML=error;
            }

            if(error=="<center>Veuillez indiquer le numéro a contacté pour ce jobs.</center>"){
              document.getElementById('numero').style.borderColor='red';
              document.getElementById('nu').innerHTML=error;
            }
     
          if(error=="<center>Veuillez entrez les condition a repecté.</center>"){
              document.getElementById('condition').style.borderColor='red';
              document.getElementById('co1').innerHTML=error;
            }


            if(error=="<center>Veuillez entrez l'aemplacement de l'entreprise.</center>"){
              document.getElementById('lieu').style.borderColor='red';
              document.getElementById('li').innerHTML=error;
            }        

        if(error=="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            setTimeout(()=>{
              location.href='ad-jobs';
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
         document.getElementById('contenu').style.borderColor='';
     document.getElementById('co').innerHTML='';
    },3000)

     setTimeout(function(){
         document.getElementById('numero').style.borderColor='';
     document.getElementById('nu').innerHTML='';
    },3000)

   setTimeout(function(){
         document.getElementById('condition').style.borderColor='';
     document.getElementById('co1').innerHTML='';
    },3000)

   setTimeout(function(){
         document.getElementById('lieu').style.borderColor='';
     document.getElementById('li').innerHTML='';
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
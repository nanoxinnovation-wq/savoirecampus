<?php 
require('../server/index.php');
if($res['abonement'] !=null){
}else{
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
      <a href="autre">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Publication d'une demande de cohabition</h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        
      

<div class="mb-24">
  <label for="marque">Emplacement de la maison</label>
  <input type="text" class="input-field" id="localisation" placeholder="Ex : au secteur 29 à coté de la cité universitaire">
  <strong id="lo" style="color:red;font-weight: bold;"></strong>
</div>


<div class="mb-24">
  <label for="depart">Loyer</label>
  <input type="number" class="input-field" id="loyer" placeholder="Prix du loyer">
  <strong id="lo1" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="condition">Les conditions du ballieur</label>
  <textarea id="condition" cols="6" class="input-field" placeholder="A mettre néant s'il n'y a pas de condition"></textarea>
  <strong id="co" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="condition">Vos conditions</label>
  <textarea id="condition1" cols="6" class="input-field" placeholder="A mettre néant s'il vous n'avez pas de condition"></textarea>
  <strong id="co1" style="color:red;font-weight: bold;"></strong>
</div>

        <div class="pay-btn mt-64" id="bouton">
        <button type="button" onclick="valide()" class="btn-primary" data-bs-toggle="modal" data-bs-target="#orderSuccessModal">Publier</button>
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
    var localisation=document.getElementById('localisation').value
    var loyer=document.getElementById('loyer').value
    var condition=document.getElementById('condition').value
    var condition1=document.getElementById('condition1').value
    const formData= new FormData();
    formData.append("localisation",localisation);
    formData.append("loyer",loyer);
    formData.append("condition",condition);
    formData.append("condition1",condition1);
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-cohabitation',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()
console.log(error)
            if(error=="<center>Ce champ ne doit pas être vide.</center>"){
              document.getElementById('localisation').style.borderColor='red';
              document.getElementById('lo').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez indiquer le prix du loyer.</center>"){
              document.getElementById('loyer').style.borderColor='red';
              document.getElementById('lo1').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez indiquer les conditions du ballieur a mettre néan s'il n'y a pas de condition.</center>"){
              document.getElementById('condition').style.borderColor='red';
              document.getElementById('co').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

            if(error=="<center>Veuillez indiquer vos condition du ballieur a mettre néan s'il n'y a pas de condition.</center>"){
              document.getElementById('condition').style.borderColor='red';
              document.getElementById('co1').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

        if(error=="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
            setTimeout(()=>{
              location.href='ad-cohabitation';
            },3000)    
        }
      }
    }
    xhr.send(formData);
    setTimeout(function(){
         document.getElementById('localisation').style.borderColor='';
     document.getElementById('lo').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('loyer').style.borderColor='';
     document.getElementById('lo1').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('condition').style.borderColor='';
     document.getElementById('co').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('condition1').style.borderColor='';
     document.getElementById('co1').innerHTML='';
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
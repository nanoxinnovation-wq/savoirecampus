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
      <h3 class="main-title">Publication d'un co-voiturage</h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        
       <div class="mb-24">
  <label for="type">Type d’engin</label>
  <div class="position-relative">
    <img src="assets/svg/arrow-ios-back.svg" alt="icon" class="icon">
    <select class="input-field" id="type">
      <option value="">Sélectionnez votre moyen de déplacement</option>
      <option value="Moto">Moto</option>
      <option value="Véhicule">Véhicule</option>
    </select>
    <strong id="ty" style="color:red;font-weight: bold;"></strong>
  </div>
</div>

<div class="mb-24">
  <label for="marque">Marque de l’engin</label>
  <input type="text" class="input-field" id="marque" placeholder="Entrez la marque de votre engin">
  <strong id="ma" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="année">Ancienneté de l’engin</label>
  <select class="input-field" id="année">
    <option value="">Sélectionnez la durée</option>
    <option value="1 mois">1 mois</option>
    <option value="2 mois">2 mois</option>
    <option value="3 mois">3 mois</option>
    <option value="4 mois">4 mois</option>
    <option value="5 mois">5 mois</option>
    <option value="6 mois">6 mois</option>
    <option value="7 mois">7 mois</option>
    <option value="8 mois">8 mois</option>
    <option value="9 mois">9 mois</option>
    <option value="10 mois">10 mois</option>
    <option value="11 mois">11 mois</option>
    <option value="12 mois">12 mois</option>
    <option value="Plus de 1 an">Plus de 1 an</option>
  </select>
  <strong id="an" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="appartenance">Êtes-vous le propriétaire de l’engin&nbsp;?</label>
  <select class="input-field" id="appartenance">
    <option value="">Sélectionnez une option</option>
    <option value="Oui l'engin est a mon nom">Oui l'engin est a mon nom</option>
    <option value="Non appartient à un membre de la famille">Non, il appartient à un membre de la famille</option>
  </select>
  <strong id="ap" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="depart">Lieu de départ</label>
  <input type="text" class="input-field" id="depart" placeholder="Entrez votre lieu de départ">
  <strong id="de" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="arrivée">Destination</label>
  <input type="text" class="input-field" id="arrivée" placeholder="Entrez votre lieu d’arrivée">
  <strong id="ar" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="traget">Fréquence hebdomadaire du trajet ( le nombre de fois que vous fait le même trajet par semaine )</label>
  <select class="input-field" id="traget">
    <option value="">Sélectionnez une fréquence</option>
    <option value="1 fois">1 fois</option>
    <option value="2 fois">2 fois</option>
    <option value="3 fois">3 fois</option>
    <option value="4 fois">4 fois</option>
    <option value="5 fois">5 fois</option>
    <option value="6 fois">6 fois</option>
    <option value="7 fois">7 fois</option>
  </select>
  <strong id="tr" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="condition">Conditions à respecter</label>
  <textarea id="condition" cols="6" class="input-field" placeholder="Indiquez clairement les règles à respecter pour un bon covoiturage."></textarea>
  <strong id="co" style="color:red;font-weight: bold;"></strong>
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
    var type=document.getElementById('type').value
    var marque=document.getElementById('marque').value
    var année=document.getElementById('année').value
    var appartenance=document.getElementById('appartenance').value
    var depart=document.getElementById('depart').value
    var arrivée=document.getElementById('arrivée').value
    var traget=document.getElementById('traget').value
    var condition=document.getElementById('condition').value
    const formData= new FormData();
    formData.append("type",type);
    formData.append("marque",marque);
    formData.append("année",année);
    formData.append("appartenance",appartenance);
    formData.append("depart",depart);
    formData.append("arrivée",arrivée);
    formData.append("traget",traget);
    formData.append("condition",condition);
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-covoiturage',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()
console.log(error)
            if(error=="<center>Veuillez sélectionner le type de votre engin.</center>"||error=="<center>Le type d’engin saisi est incorrect.</center>"){
              document.getElementById('type').style.borderColor='red';
              document.getElementById('ty').innerHTML=error;
            }


             if(error=="<center>Veuillez entrer la marque de votre engin.</center>"){
              document.getElementById('marque').style.borderColor='red';
              document.getElementById('ma').innerHTML=error;
            }


             if(error=="<center>Ce champ ne doit pas être vide.</center>"){
              document.getElementById('appartenance').style.borderColor='red';
              document.getElementById('ap').innerHTML=error;
            }

            if(error=="<center>Veuillez indiquer votre lieu de départ.</center>"){
              document.getElementById('depart').style.borderColor='red';
              document.getElementById('de').innerHTML=error;
            }

            if(error=="<center>Veuillez indiquer votre lieu d’arrivée.</center>"){
              document.getElementById('arrivée').style.borderColor='red';
              document.getElementById('ar').innerHTML=error;
            }

             if(error=="<center>Veuillez rédiger vos conditions de covoiturage.</center>"){
              document.getElementById('condition').style.borderColor='red';
              document.getElementById('co').innerHTML=error;
            } 
            if(error=="<center>Veuillez indiquer l'ancienneté de votre engin.</center>"){
              document.getElementById('année').style.borderColor='red';
              document.getElementById('an').innerHTML=error;
            }   
  

            if(error=="<center>Veuillez indiquer le nombre de fois que vous effectuez ce trajet par semaine.</center>"){
              document.getElementById('traget').style.borderColor='red';
              document.getElementById('tr').innerHTML=error;
            }

            

        if(error=="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            setTimeout(()=>{
              location.href='ad-covoiturage';
            },3000)    
        }
      }
    }

    
    xhr.send(formData);
    

    setTimeout(function(){
         document.getElementById('type').style.borderColor='';
     document.getElementById('ty').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('marque').style.borderColor='';
     document.getElementById('ma').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('appartenance').style.borderColor='';
     document.getElementById('ap').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('depart').style.borderColor='';
     document.getElementById('de').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('arrivée').style.borderColor='';
     document.getElementById('ar').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('condition').style.borderColor='';
     document.getElementById('co').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('traget').style.borderColor='';
     document.getElementById('tr').innerHTML='';
    },3000)

    setTimeout(function(){
         document.getElementById('année').style.borderColor='';
     document.getElementById('an').innerHTML='';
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
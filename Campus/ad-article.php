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
      <h3 class="main-title">Publication d'un article de commerce</h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        
      

<div class="mb-24">
  <label for="marque">Titre</label>
  <input type="text" class="input-field" id="titre" placeholder="Ex : document,téléphone,etc">
  <strong id="ti" style="color:red;font-weight: bold;"></strong>
</div>
<div class="mb-24">
  <label for="marque">Qualité</label>
  <select class="input-field" id="qualité" >
    <option value="">Choisir la qualité de votre produit</option>
    <option value="Neuf">Neuf</option>
    <option value="Seconde mains">Seconde mains</option>
    <option value="Ancien de plus de 1 ans d'utilisation">Ancien de plus de 1 ans d'utilisation</option>
  </select>
  <strong id="qu" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="depart">prix</label>
  <input type="number" class="input-field" id="prix" placeholder="Prix du votre produit">
  <strong id="pr" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="depart">photo du produit</label>
  <input type="file" class="input-field" id="fichier" placeholder="Prix du votre produit">
  <strong id="fi" style="color:red;font-weight: bold;"></strong>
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
    var titre=document.getElementById('titre').value
    var qualité=document.getElementById('qualité').value
    var prix=document.getElementById('prix').value
    var fichier=document.getElementById('fichier').files[0]
    const formData= new FormData();
    formData.append("titre",titre);
    formData.append("qualité",qualité);
    formData.append("prix",prix);
    formData.append("fichier",fichier);
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-article',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()
console.log(error)
            if(error=="Veuillez entrer le nom du produit.</center>"|| error=="<center>Le nom saisi est trop court ou incorrect.</center>"){
              document.getElementById('titre').style.borderColor='red';
              document.getElementById('ti').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez choisir la qualité de votre article de commerçe.</center>"){
              document.getElementById('qualité').style.borderColor='red';
              document.getElementById('qu').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez entrez votre prix.</center>"){
              document.getElementById('prix').style.borderColor='red';
              document.getElementById('pr').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

            if(error=="<center>Erreur l'or du transfère du fichier"|| error=="<center>L'extension de image est invalide"|| error=="<center>Veuillez choisir une image"){
              document.getElementById('fichier').style.borderColor='red';
              document.getElementById('fi').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

        if(error=="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
            setTimeout(()=>{
              location.href='autre';
            },3000)    
        }
      }
    }
    xhr.send(formData);
    setTimeout(function(){
         document.getElementById('titre').style.borderColor='';
     document.getElementById('ti').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('qualité').style.borderColor='';
     document.getElementById('qu').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('prix').style.borderColor='';
     document.getElementById('pr').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('fichier').style.borderColor='';
     document.getElementById('fi').innerHTML='';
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
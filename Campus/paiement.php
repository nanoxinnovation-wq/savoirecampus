<?php 
require('../server/index.php');
if($res['abonement'] !=""){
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
  <script type="text/javascript">
   
   

     function getCookie(name){
      let value= `; ${document.cookie}`;
      let pars=value.split(`; ${name}=`);
      if(pars.length ===2) return pars.pop().split(';').shift();
    }

   if(getCookie('6e1c1e0942289efc7f35b10478a46bca') && getCookie('94a08da1fecbb6e8b46990538c7b50b2') ){
    
    }else{
      location.href='../auth/index'; 
    }
  </script>
</head>
<body class="scrollbar-hidden">
  

  <main class="profile-main user-payment">
    <!-- page-title -->
    <div class="page-title">
      <a href="paramètre">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Paiement </h3>
     
    </div>

    <!-- payment-method start -->
    <section class="payment-method px-24">
      <!-- visa -->
      <label for="visa-card" class="custom-check-container payment-container pt-16">
        <input type="radio" name="payment" id="visa-card" checked="">
        <span class="checkmark"></span>
        <span class="d-flex gap-12">
          <span class="icon shrink-0 rounded-full d-flex align-items-center justify-content-center">
            <img src="../logo/orange.png" alt="card" class="img-fluid">
          </span>
          <span class="d-block text flex-grow pb-16">
            <small class="d-block payment-method-card-title">Orange Monney</small>
            <small class="d-block pt-04 pb-8 payment-method-card-num">Dernière étape : pour voir le code de paiement. Poursuivez en cliquant sur "Continuer".</small>
            <small class="d-block payment-method-card-num"></small>
          </span>
        </span>
      </label>

     
    </section>
    <!-- payment-method end -->

    <!-- select-btn start -->
    <div class="select-btn bottom-btn px-24 pt-24 pb-36">
      <button type="button" onclick="ouvrire()" class="btn-primary">Continuer</button>
    </div>
    <!-- select-btn end -->
  </main>
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" onclick="fermer()" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>
  <img src="../logo/images.png" alt="Icône déverrouillée" style="color:green;border-radius: 15px;" width="80" height="80">
             <img src="../logo/images.png" alt="Icône déverrouillée" style="color:green;border-radius: 15px;" width="100" height="100">
    <h4>Veuillez composer le code suivant : <strong style="color:green"> *144*10*06032881*1200# ou *144*10*56229932*1200#</strong > Pour activer votre abonnement SavoireCampus, l’activation se fera  au cours des heures qui suivent.
 si vous avez utilisé un numéro différent de celui indiqué lors de la création du compte, merci de bien vouloir faire une capture d’écran du paiement et l’envoyer au +226 56 60 39 13. </h4>
   
    
  </div>
</div>
  <!-- jquery -->
  <script type="text/javascript">
    function ouvrire(){
      document.getElementById('inscriptionModal').style.display=''
    }
    function fermer(){
      document.getElementById('inscriptionModal').style.display='none'
    }
  </script>
  <script src="assets/js/jquery-3.6.1.min.js"></script>

  <!-- bootstrap -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!-- jquery ui -->
  <script src="assets/js/jquery-ui.js"></script>

  <!-- mixitup -->
  <script src="assets/js/mixitup.min.js"></script>

 <script src="../online.js"></script>

  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>


  <!-- script -->
  <script src="assets/js/script.js"></script>
</body>
</html>
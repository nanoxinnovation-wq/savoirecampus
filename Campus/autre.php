<?php 
require('../server/index.php');
if($res['abonement'] !=null){
}else{
  header('location:paramètre');
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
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

  <!-- common -->
  <link rel="stylesheet" href="assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="assets/css/animations.css">

  <!-- welcome -->
  <link rel="stylesheet" href="assets/css/welcome.css">

  <!-- datetimepicker -->
  <link rel="stylesheet" href="assets/css/datetimepicker.css">

  <!-- booking -->
  <link rel="stylesheet" href="assets/css/booking.css">
</head>
<body class="scrollbar-hidden">
  

  <main class="booking-main checkout-hotel">
    <!-- page-title -->
    <div class="page-title">
      <a href="paramètre">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Autres fonctionnalités</h3>
    </div>

    <div class="details-body">
     
      <!-- payment-method -->
      <section class="payment-method pt-12">
        
        <ul>
          <li class="mb-16">
            <a href="ad-formation">
            <label class="pay-card-container d-flex align-items-center gap-20">
              <img src="../logo/cours.png" width="40" height="40" alt="Visa">
              <h4 style="font-weight:bold;">Lançez une formation</h4>
            </label>
            </a>
          </li>
          <li>
            <a href="ad-covoiturage">
            <label class="pay-card-container d-flex align-items-center gap-20">
              <img src="../logo/covoiturage.png" width="40" height="40" alt="Covoiturage">
              <h4 style="font-weight:bold;">Lançez un covoiturage</h4>
              
            </label>
            </a>
          </li><br>
          <li>
            <a href="ad-cohabitation">
            <label class="pay-card-container d-flex align-items-center gap-20">
            <img src="../logo/concubin.png" width="40" height="40" alt="master">
              <h4 style="font-weight:bold;">Demande de cohabitation</h4>
             
            </label>
            </a>
          </li><br>
          <li>
            <a href="ad-cv-lm">
            <label class="pay-card-container d-flex align-items-center gap-20">
            <img src="../logo/cv.png" width="40" height="40" alt="master">
              <h4 style="font-weight:bold;">Rédaction de cv et lettre de motivation</h4>
             
            </label>
            </a>
          </li><br>
          <li>
            <a href="ad-article">
            <label class="pay-card-container d-flex align-items-center gap-20">
            <img src="../logo/4.png" width="40" height="40" alt="master">
              <h4 style="font-weight:bold;">Article de commerce</h4>
             
            </label>
            </a>
          </li><br>
          
        </ul>
      </section>

      <!-- pay-btn -->
      
    </div>
    <!-- order-info end -->
  </main>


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
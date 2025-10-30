<?php 
require('../server/index.php');
if(isset($_GET['id_service'])){
$user=$db->prepare("SELECT * FROM utilisateur WHERE id_unique=?");
          $user->execute([$_GET['id_service']]);
          $user=$user->fetch();
        }else{
          header('location:micro-service');
          exit;
        }
?>
<!DOCTYPE html>
<html lang="en"><head>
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
    <a href="micro-service">
    <div class="page-title">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      <h3 class="main-title">Détail du micro service</h3>
    </div>
</a>
    <div class="details-body">
      <!-- order item -->
      <section class="order-info pb-12">
        <!-- item -->
        <div class="item d-flex align-items-center gap-16 w-100">
          <div class="image shrink-0 overflow-hidden radius-8">
            <img src="../logo/micro.png" alt="Place" class="img-fluid w-100 h-100 object-fit-cover">
          </div>
    
          <div class="content flex-grow">
            <h4 style="text-transform:uppercase;"></h4>
            <p class="d-flex align-items-center gap-04 location mt-04">
              <img src="assets/svg/map-marker.svg" alt="icon">
              Uttar Pradesh, India 
            </p>
            <p class="rating d-flex align-items-center gap-04 mt-16">
              <img src="assets/svg/star-yellow.svg" alt="icon">
              4.4 <span>(41)</span>
            </p>
          </div>
        </div>
      </section>

      <!-- customer-info start -->
      <section class="customer-info py-12">
        <div class="title mb-16">
          <h4> Info</h4>
        </div>

        <ul>
          <li class="d-flex align-items-center justify-content-between">
            <p>Nom</p>
            <p><?= $user['nom'] ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Prénom</p>
            <p><?= $user['prenom'] ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Numéro de téléphone</p>
            <p>+226<?= $user['numero'] ?></p>
          </li>
        </ul>
      </section>
      <!-- customer-info end -->

      <!-- order-info start -->
      <section class="customer-info order-info py-12">
        <!-- title -->
        <div class="title mb-16">
          <h4>Autre Info</h4>
        </div>

        <ul class="pb-24">
          <li class="d-flex align-items-center justify-content-between">
            <p>Université</p>
            <p><?= $user['université'] ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Filière</p>
            <p><?= $user['filière'] ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Check Out</p>
            <p>June 14, 2022</p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Activité extra-universitaire</p>
            <p><?= $user['activité'] ?></p>
          </li>
        </ul>

       
      <!-- pay-btn -->
      <div class="pay-btn mt-64">
        <button type="button" class="btn-primary" data-bs-toggle="modal" data-bs-target="#orderSuccessModal">Contacter <?= $user['prenom'] ?></button>
      </div>
    </div>
    <!-- order-info end -->
  </main>

  <!-- checkout date-modal start -->
  <div class="modal fade orderSuccessModal modalBg" id="orderSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center">
          <img src="assets/images/booking/thumsup.png" alt="">
          <h3 class="pt-30">Order Successful</h3>
          <p class="pt-8 pb-30">Voulez vous vraiment contacté <?= $user['prenom'] ?> <?= $user['nom'] ?>.</p>
          <a href="tel:+226<?= $user['numero'] ?>" class="btn-primary" target="_blank">Continue</a>
        </div>
      </div>
    </div>
  </div>
  <!-- checkout date-modal end -->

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
  
  </body></html>
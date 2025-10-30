<?php 
require('../server/index.php');
if($res['role'] != 1){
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
      <h3 class="main-title">Administration</h3>
    </div>

    <div class="details-body">
      <!-- order item -->
      <section class="order-info pb-12">
        <!-- item -->
        <div class="item d-flex align-items-center gap-16 w-100">
          <div class="image shrink-0 overflow-hidden radius-8">
            <img src="../logo/logo1.png" alt="Place" class="img-fluid w-100 h-100 object-fit-cover">
          </div>
    
          <div class="content flex-grow">
            <h4>SavoireCampus</h4>
            <p class="d-flex align-items-center gap-04 location mt-04">
              <img src="assets/svg/map-marker.svg" alt="icon">
              BOBO Dioulasso 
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
          <h4>Les Statistique de la plateforme</h4>
        </div>

        <ul>
          <!--- pour le compteur du nombre totale d'étudiant --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Nombre totale d'étudiant</p>
            <?php
            $client=$db->prepare('SELECT id_unique FROM utilisateur');
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Nombre totale d'abonné</p>
            <?php 
            
            $client=$db->prepare('SELECT id_unique FROM utilisateur WHERE abonement !="" ');
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }else{
                      $count=0;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Nombre totale de sujets</p>
            <?php 
            
            $client=$db->prepare('SELECT id_produit FROM devoir');
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
          <!--- pour le compteur des tp-td --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Nombre totale de covoiturage</p>
            <?php 
            $client=$db->prepare('SELECT id FROM covoiturage');
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
          <!--- pour le compteur des ancien devoir --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Nombre totale de cohabitation</p>
            <?php 
            $client=$db->prepare('SELECT id FROM cohabitation');
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
        </ul>
      </section>
      <!-- customer-info end -->

      <!-- order-info start -->
      <section class="customer-info order-info py-12">
        <!-- title -->
        <div class="title mb-16">
          <h4>Classement par université</h4>
        </div>

        <ul class="pb-24" id="université">
          
           <!--- pour le compteur des etudiant de luniversité nazi boni --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Université Nazi Boni</p>
            <?php 
            $client=$db->prepare("SELECT id_unique FROM utilisateur WHERE université='Université Nazi Boni'");
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
           <!--- pour le compteur des etudiant de Université Joseph Ki-Zerbo --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Université Joseph Ki-Zerbo</p>
            <?php 
            $client=$db->prepare("SELECT id_unique FROM utilisateur WHERE université='Université Joseph Ki-Zerbo'");
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
           <!--- pour le compteur des etudiant de Université Norbert Zongo --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Université Norbert Zongo</p>
            <?php 
            $client=$db->prepare("SELECT id_unique FROM utilisateur WHERE université='Université Norbert Zongo'");
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
           <!--- pour le compteur des etudiant de Université Thomas Sankara --->
          <li class="d-flex align-items-center justify-content-between">
            <p>Université Thomas Sankara</p>
            <?php 
            $client=$db->prepare("SELECT id_unique FROM utilisateur WHERE université='Université Thomas Sankara'");
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }               
                    
                    } ?>
            <p ><?php echo $count ?></p>
          </li>
        </ul>

        <!-- total-price -->
        <div class="price border-t d-flex align-items-center justify-content-between pt-24">
          <p>Capitale</p>
          <?php 
            
            $client=$db->prepare('SELECT id_unique FROM utilisateur WHERE abonement !="" ');
                 $client->execute();
                 $client=$client->fetchAll();
                 $count=0;

                 foreach ($client as $client) {
                   // code...
                  if($client){
                      $count++;
                  }else{
                      $count=0;
                  }               
                    
                    } ?>
          <p><span><?php echo $count*1200; ?> FCFA</span></p>
        </div>

  
        
      </section>


      <!-- payment-method -->
      <section class="payment-method pt-12">
        <div class="title mb-16">
          <h4>Publication</h4>
        </div>
        <ul>
            <li>
            <a href="admin-user">
            <label class="pay-card-container d-flex align-items-center gap-20">
                 <img src="../logo/1.svg" width="40" height="40" alt="TD-TP">
              <h4 style="font-weight:bold;">Abonnement untilisateur</h4>
              
            </label>
            </a>
          </li><br>
           <li>
            <a href="parainage">
            <label class="pay-card-container d-flex align-items-center gap-20">
                 <img src="../logo/78.png" width="40" height="40" alt="TD-TP">
              <h4 style="font-weight:bold;">Parainage</h4>
              
            </label>
            </a>
          </li><br>
          <li>
            <a href="ad-correction">
            <label class="pay-card-container d-flex align-items-center gap-20">
              <img src="../logo/coorection.png" width="40" height="40" alt="TD-TP">
              <h4 style="font-weight:bold;">Correction</h4>
              
            </label>
            </a>
          </li><br>
          <li>
            <a href="ad-devoir">
            <label class="pay-card-container d-flex align-items-center gap-20">
            <img src="../logo/devoir.png" width="40" height="40" alt="master">
              <h4 style="font-weight:bold;">Ancien Devoirs</h4>
             
            </label>
            </a>
          </li><br>
          <li>
            <a href="ad-jobs">
            <label class="pay-card-container d-flex align-items-center gap-20">
              <img src="../logo/job.png" width="40" height="40" alt="TD-TP">
              <h4 style="font-weight:bold;">Ajouté un jobs</h4>
              
            </label>
            </a>
          </li><br>
        </ul>
      </section>


       <!-- payment-method -->
      <section class="payment-method pt-12">
        <div class="title mb-16">
          <h4>autres</h4>
        </div>
        <ul>
          <li class="mb-16">
            <a href="admin-formation">
            <label class="pay-card-container d-flex align-items-center gap-20">
              <img src="../logo/cours.png" width="40" height="40" alt="Visa">
              <h4 style="font-weight:bold;">Les formation</h4>
            </label>
            </a>
          </li>
          <li>
            <a href="admin-covoiturage">
            <label class="pay-card-container d-flex align-items-center gap-20">
              <img src="../logo/covoiturage.png" width="40" height="40" alt="Covoiturage">
              <h4 style="font-weight:bold;">Co-voiturage</h4>
              
            </label>
            </a>
          </li><br>
          <li>
            <a href="admin-cohabitation">
            <label class="pay-card-container d-flex align-items-center gap-20">
            <img src="../logo/concubin.png" width="40" height="40" alt="master">
              <h4 style="font-weight:bold;">Cohabitation</h4>
             
            </label>
            </a>
          </li><br>
          <li>
            <a href="admin-article">
            <label class="pay-card-container d-flex align-items-center gap-20">
            <img src="../logo/4.png" width="40" height="40" alt="master">
              <h4 style="font-weight:bold;">Article de commerce</h4>
             
            </label>
            </a>
          </li>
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

  <!-- gasp -->
  <script src="../../../../ajax/libs/gsap/3.12.3/gsap.min.js"></script>

  <!-- draggable -->
  <script src="../../../../ajax/libs/gsap/3.12.3/Draggable.min.js"></script>
  
  <!-- swiper -->
  <script src="assets/js/swiper-bundle.min.js"></script>
  
  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>
  
  <!-- google-map api -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCodvr4TmsTJdYPjs_5PWLPTNLA9uA4iq8&callback=initMap" type="text/javascript"></script>
  
  <!-- script -->
  <script src="assets/js/script.js"></script>
  </body>
  </html>
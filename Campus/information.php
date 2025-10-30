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
  

  <main>
    <!-- page-title -->
    <div class="page-title">
      <a href="paramètre">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Information personnelle</h3>
    </div>

    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
      <form action="#">
        <div class="mb-24">
          <p>Nom</p><br>
          <label><?= $res['nom']; ?></label>
        </div>
        <div class="mb-24">
          <p>Prénom</p><br>
          <label><?= $res['prenom']; ?></label>
          
        </div>
        <div class="mb-24">
          <p>Numéro de téléphone</p><br>
          <label>+226<?= $res['numero']; ?></label>
          
        </div>
        <div class="mb-24">
          <p>Université</p><br>
          <label><?= $res['université']; ?></label> 
        </div>
        <div class="mb-24">
          <p>Filière</p><br>
          <label><?= $res['filière']; ?></label>
          
        </div>
        <div class="mb-24">
          <p>Niveau d'étude</p><br>
          <label><?= $res['niveau']; ?></label>
          
        </div>
        <div class="mb-24">
          <p>Activité extra-universitaire</p><br>
          <label><?= $res['activité']; ?></label>
          
        </div>
      </form>
    </section>
    <!-- add-address end -->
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
<script src="../online.js"></script>

  <!-- script -->
  <script src="assets/js/script.js"></script>
</body>
</html>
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

  <!-- common -->
  <link rel="stylesheet" href="assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="assets/css/animations.css">

  <!-- welcome -->
  <link rel="stylesheet" href="assets/css/welcome.css">

  <!-- ticket -->
  <link rel="stylesheet" href="assets/css/ticket.css">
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
 

  <main class="ticket-detail">
    <!-- page-title -->
    <div class="page-title">
      <a href="paramètre">
      <button type="button" onclick="clik(alert('salut'))" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Mon Abonnement</h3>
    </div>
<?php if(empty($res['abonement'])){ ?>
   <div class="details-body">
      <!-- invoice number -->
      <div class="invoice-number d-flex align-items-center justify-content-between pb-20">
        <p>ID : <?= mb_strtoupper($res['id_unique'],'UTF-8'); ?></p>
        
      </div>

      <!-- order-card start -->
      <section class="order-card py-12">  
        <!-- order item -->
        <div class="item d-flex align-items-center gap-16 w-100">
          <div class="image shrink-0 overflow-hidden radius-8">
            <img src="../logo/logo1.png" alt="Place" class="img-fluid w-100 h-100 object-fit-cover">
          </div>
  
          <div class="content flex-grow">
            <h4>Mon Abonnement SavoireCampus</h4>
            <p class="d-flex align-items-center gap-04 location mt-04">
              <img src="assets/svg/map-marker.svg" alt="icon">
              <?= $res['université']; ?>
            </p>
            <p class="rating d-flex align-items-center gap-04 mt-16">
              <img src="assets/svg/star-yellow.svg" alt="icon">
              4.4 <span>(41)</span>
            </p>
          </div>
        </div>
      </section>
      <!-- order-info end -->

      <!-- customer-info start -->
      <section class="customer-info py-12">
        <div class="title mb-16">
          <h4>Information personnelle</h4>
        </div>
  
        <ul>
          <li class="d-flex align-items-center justify-content-between">
            <p>Nom</p>
            <p><?= $res['nom']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Prénom</p>
            <p><?= $res['prenom']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Numéro de téléphone</p>
            <p>+226<?= $res['numero']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Université</p>
            <p><?= $res['université']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Filière</p>
            <p><?= $res['filière']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Niveau d'étude </p>
            <p><?= $res['niveau']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Abonnement en cour</p>
            <p class="success" style="color:red;">---</p>
          </li>
        </ul>
      </section>
      <!-- customer-info end -->


     

      
  
     
    </div>
<?php }else{ ?>
    <div class="details-body">
      <!-- invoice number -->
      <div class="invoice-number d-flex align-items-center justify-content-between pb-20">
        <p>ID : <?= mb_strtoupper($res['id_unique'],'UTF-8'); ?></p>
        
      </div>

      <!-- order-card start -->
      <section class="order-card py-12">  
        <!-- order item -->
        <div class="item d-flex align-items-center gap-16 w-100">
          <div class="image shrink-0 overflow-hidden radius-8">
            <img src="../logo/logo1.png" alt="Place" class="img-fluid w-100 h-100 object-fit-cover">
          </div>
  
          <div class="content flex-grow">
            <h4>Mon Abonnement SavoireCampus</h4>
            <p class="d-flex align-items-center gap-04 location mt-04">
              <img src="assets/svg/map-marker.svg" alt="icon">
              <?= $res['université']; ?>
            </p>
            <p class="rating d-flex align-items-center gap-04 mt-16">
              <img src="assets/svg/star-yellow.svg" alt="icon">
              4.4 <span>(41)</span>
            </p>
          </div>
        </div>
      </section>
      <!-- order-info end -->

     <!-- customer-info start -->
      <section class="customer-info py-12">
        <div class="title mb-16">
          <h4>Information personnelle</h4>
        </div>
  
        <ul>
          <li class="d-flex align-items-center justify-content-between">
            <p>Nom</p>
            <p><?= $res['nom']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Prénom</p>
            <p><?= $res['prenom']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Numéro de téléphone</p>
            <p>+226<?= $res['numero']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Université</p>
            <p><?= $res['université']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Filière</p>
            <p><?= $res['filière']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Niveau d'étude </p>
            <p><?= $res['niveau']; ?></p>
          </li>
          
        </ul>
      </section>
      <!-- customer-info end -->

      <!-- order-info start -->
      <section class="customer-info pt-12 pb-24">
        <div class="title mb-16">
          <h4>Info sur votre abonnement</h4>
        </div>
  
        <ul>
          <li class="d-flex align-items-center justify-content-between">
            <p>Date D'inscription</p>
            <p><?= $res['date_ins']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Date d'abonnement</p>
            <p><?= $res['date_up']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Fin d'abonnement</p>
            <p><?= $res['abonement']; ?></p>
          </li>
          <li class="d-flex align-items-center justify-content-between">
            <p>Il vous reste</p>
            <p class="success" style="color:green;"><?= $jour; ?> jours</p>
          </li>
        </ul>
      </section>
      <!-- order-info end -->

      <!-- download-btn start -->
      <div class="download-btn mt-64">
        <button type="button" class="btn-primary">Download PDF</button>
      </div>
    </div>
  <?php } ?>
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
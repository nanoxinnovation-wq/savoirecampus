<?php 
require('../server/index.php');
?>
<!DOCTYPE html>
<html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>SavoireCampus</title>

  <!-- favicon -->
  <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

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
</head>
<body class="scrollbar-hidden">

  <main class="ticket">
    <!-- page-title -->
    <div class="page-title">
      <h3 class="main-title">Les formation</h3>
    </div>

    <!-- tab -->
    <section class="ticket-tab">
      
      <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade active show" id="booked-tab-pane" role="tabpanel" aria-labelledby="booked-tab" tabindex="0">

            <?php
          $formation=$db->prepare("SELECT * FROM cours ");
          $formation->execute();
          $formation=$formation->fetchAll();
          if(isset($formation) && !empty($formation)){
            foreach ($formation as $key ) {
              // code...
            
            ?>
          <!-- item 1 -->
          <div class="ticket-card radius-8">
            <!-- card-title -->
            <div class="card-title d-flex align-items-center justify-content-between">
              <p>Publier le <?= $key['date_publication']; ?></p>
              <?php 
              if($key['validation']=="0"){?>
              <span>En attends</span>
            <?php }else{ ?>
               <span style="background-color:green;color: white;">Validé</span>
            <?php } ?>
            </div>

            <!-- card-item -->
            <div class="card-item d-flex align-items-center gap-16 w-100">
              <div class="image shrink-0 overflow-hidden radius-8">
                <img src="../Formation/<?= $key['fichier']; ?>" alt="<?= $key['nom']; ?>" class="img-fluid w-100 h-100 object-fit-cover">
              </div>
      
              <div class="content flex-grow">
                <h4 style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px"><?= $key['nom']; ?></h4>
                <p class="d-flex align-items-center gap-04 location mt-04">
                  <img src="assets/svg/map-marker.svg" alt="icon">
                  <?= $key['lieu']; ?>
                </p>
                <p class="rating d-flex align-items-center gap-04 mt-16">
                  <span >Débute le <?= $key['date1']; ?> à la <?= $key['heure']; ?></span><br><span >Et prends fin le <?= $key['date1']; ?> </span>
                </p>
                
              </div>
            </div>


           <div class="card-footer">
              <div class="top d-flex align-items-center justify-content-between">
                <div>
                  <?php
                if($key['prix']==""){ ?>
               
                <h3 style="color:green;">Gratuit</h3>
          <?php }else{ ?>
            <p>Prix de la formation</p>
                <h3><?= $key['prix']; ?> FCFA</h3>
          <?php } ?>

                </div>
  
                <a href="detail-formation?id_formation=<?= $key['id_produit']; ?>" class="rating" >Detail</a>
              </div><br>
               <?php
                if($res['role']=="1"){ ?>
              <a href="Validation-formation?id_formation=<?= $key['id_produit']; ?>&token_validation=<?= bin2hex(random_bytes(24)) ?>" style="width:300px">Validé</a>
              <?php } ?>
            </div>
            

          </div>
          <?php } ?>
          <?php } ?>
         

        </div>
       
      </div>
    </section>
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

</body></html>
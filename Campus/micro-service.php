<?php 
require('../server/index.php');
?>
<!DOCTYPE html>
<html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>SavoirCampus</title>

  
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

  <!-- details -->
  <link rel="stylesheet" href="assets/css/home.css">
</head>
<body class="scrollbar-hidden">
 

  <main class="tour-guide">
    <!-- page-title -->
      <a href="home">
    <div class="page-title">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      <h3 class="main-title">Micro Service</h3>

    </div>
     </a>

    <section class="guide px-24 pb-24">
      <ul>
        <!-- guide card 1 -->

         <?php 
$user=$db->prepare('SELECT * FROM utilisateur WHERE université=?');
$user->execute([$res['université']]);
$user=$user->fetchAll();
if($user){
 foreach ($user as $key ) {
  if($key['abonement'] != null && $key['id_unique'] != $_SESSION['id_unique']) { ?>

        <li>
          <a href="det-micro-service?id_service=<?= $key['id_unique'] ?>" class="d-flex gap-16 item w-fit shrink-0">
            <div class="image position-relative shrink-0">
              <img src="../logo/1.svg" alt="guide" class="guide-img object-fit-cover img-fluid radius-12">
              <div class="rating d-flex align-items-center gap-04 w-fit">
                <img src="assets/svg/star-yellow.svg" alt="Star">
                <span class="d-inline-block">4.0</span>
              </div>
            </div>
    
            <div class="content">
              <h4 style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px;text-transform: uppercase;"><?= $key['nom'] ?> <?= $key['prenom'] ?></h4>
              <h5>Service : <?= $key['activité'] ?></h5>
              <p class="d-flex align-items-center gap-8 location">
                <img src="assets/svg/map-black.svg" alt="icon">
                <?= $key['université'] ?> , <?= $key['filière'] ?>
              </p>
            </div>
          </a>
        </li>
<?php }}  }?>
      </ul>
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
<script src="../online.js"></script>
  <!-- swiper -->
  <script src="assets/js/swiper-bundle.min.js"></script>
  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>
  
  <!-- script -->
  <script src="assets/js/script.js"></script>
  
  </body></html>
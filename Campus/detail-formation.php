<?php 
require('../server/index.php');
if(isset($_GET['id_formation'])){
$formation=$db->prepare("SELECT * FROM cours WHERE id_produit=?");
          $formation->execute([$_GET['id_formation']]);
          $formation=$formation->fetch();
        }else if(isset($_GET['id_covoiturage'])){
$covoiturage=$db->prepare("SELECT * FROM covoiturage WHERE id_unique=?");
          $covoiturage->execute([$_GET['id_covoiturage']]);
          $covoiturage=$covoiturage->fetch();
        }else if(isset($_GET['id_cohabitation'])){
$cohabitation=$db->prepare("SELECT * FROM cohabitation WHERE id_habitation=?");
          $cohabitation->execute([$_GET['id_cohabitation']]);
          $cohabitation=$cohabitation->fetch();
        }else if(isset($_GET['id_marcher'])){
          $marcher=$db->prepare("SELECT * FROM marché WHERE id_marcher=?");
          $marcher->execute([$_GET['id_marcher']]);
          $marcher=$marcher->fetch();
        }else if(isset($_GET['id_jobs'])){
          $jobs=$db->prepare("SELECT * FROM jobs WHERE id_jobs=?");
          $jobs->execute([$_GET['id_jobs']]);
          $jobs=$jobs->fetch();
        }
?>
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

  <!-- datetime -->
  <link rel="stylesheet" href="assets/css/datetimepicker.css">

  <!-- details -->
  <link rel="stylesheet" href="assets/css/details.css">
</head>
<body class="scrollbar-hidden">
 <?php if(isset($_GET['id_covoiturage'])){?>

<?php if(isset($covoiturage) && !empty($covoiturage)){?>
  <main class="details vacation-details">
    <!-- banner start -->
    
    <section class="banner position-relative">
      <img src="../logo/item-16.png" alt="Banner" class="w-100  img-fluid" style="height: 500px;" >
      
      <!-- title -->
      <div class="page-title">
        <?php
                if(isset($_GET['token_validation2'])){ ?>
        <a href="mes-activité">
        <?php }else if($res['role']=="1"){ ?>
          <a href="admin-covoiturage">
        <?php }else{?>
          <a href="covoiturage">
        <?php }?>
        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
          <img src="assets/svg/arrow-left-black.svg" alt="arrow">
        </button>
      </a>
        <h3 class="main-title"> Details du co-voiturage</h3>
      </div>
    </section>
    <!-- banner end -->

    <!-- details-body start -->
    <section class="details-body">
      <!-- details-title -->
      <section class="d-flex align-items-center gap-8 details-title">
        <div class="flex-grow">
          <h3 style="text-transform: uppercase;">Co-voiturage</h3><br>
          <ul class="d-flex align-items-center gap-8">
            <li class="d-flex align-items-center gap-04">
              
              <h5>Lieux départ : <strong><?= $covoiturage['départ'] ?></strong><br><br> Destination : <?= $covoiturage['arrivée'] ?><br><br>
                Nom : <strong><?= $covoiturage['nom'] ?></strong><br><br>
                Prénom : <strong><?= $covoiturage['prenom'] ?></strong><br><br>Université : <strong><?= $covoiturage['université'] ?></strong><br><br>Filière : <strong><?= $covoiturage['filière'] ?></strong><br><br>Type d'engin : <strong><?= $covoiturage['type'] ?></strong><br><br>Marque : <strong><?= $covoiturage['marque'] ?></strong><br><br>Ancienneté de l’engin : <strong><?= $covoiturage['année'] ?></strong><br><br>Appartenance de l'engin : <strong><?= $covoiturage['appartenance'] ?></strong><br><br>Trajet éffectué : <strong><?= $covoiturage['temps_traget'] ?> par semaine</strong><br><br>Condition à respecté : <strong> <?= $covoiturage['conditions'] ?> </strong><br><br>

            </h5>
            </li>
            <li class="d-flex align-items-center gap-04">
              
              <p><span></span></p>
            </li>
          </ul>
        </div>
       
      </section>

     

       

     

      

    </section>
    <!-- details-body end -->

    <!-- details-footer start -->
    <section class="details-footer d-flex align-items-center justify-content-between gap-8 w-100">
      
               
      <p><a href="tel:+226<?= $covoiturage['numero'] ?>" target="_blank">Appel</a><span></span></p>
      
      <a href="https://wa.me/+226<?= $covoiturage['numero'] ?>" target="_blank">Whatsapp</a>
    </section>
    <!-- details-footer end -->
   

  </main>
   <?php } ?>


<?php }else if(isset($_GET['id_cohabitation'])){?>

 
<?php if(isset($cohabitation) && !empty($cohabitation)){?>
  <main class="details vacation-details">
    <!-- banner start -->
    
    <section class="banner position-relative">
      <img src="../logo/banner-2.png" alt="Banner" class="w-100  img-fluid" style="height: 500px;" >
      
      <!-- title -->
      <div class="page-title" >
        <?php
                if(isset($_GET['token_validation3'])){ ?>
        <a href="mes-activité">
        <?php }else if($res['role']=="1"){ ?>
          <a href="admin-cohabitation">
        <?php }else{?>
          <a href="cohabitation">
        <?php }?>

        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full" style="color:black;">
          <img src="assets/svg/arrow-left-black.svg" alt="arrow">
        </button>
      </a>
        <h3 class="main-title" > Details du Cohabitation</h3>
      </div>
    </section>
    <!-- banner end -->

    <!-- details-body start -->
    <section class="details-body">
      <!-- details-title -->
      <section class="d-flex align-items-center gap-8 details-title">
        <div class="flex-grow">
          <h3>Cohabitation</h3><br>
          <ul class="d-flex align-items-center gap-8">
            <li class="d-flex align-items-center gap-04">
              <h5>Lieux  : <strong><?= $cohabitation['localisation'] ?></strong><br><br>
                Nom du locataire: <strong><?= $cohabitation['nom'] ?></strong><br><br>
                Prénom du locataire: <strong><?= $cohabitation['prenom'] ?></strong><br><br>Université : <strong><?= $cohabitation['université'] ?></strong><br><br>
                Filière : <strong><?= $cohabitation['filière'] ?></strong><br><br>Numéro de téléphone : <strong>+226<?= $cohabitation['numero'] ?></strong><br><br>
                Conditions du ballieur : <strong style="color: red;"><?= $cohabitation['condition_ballieur'] ?></strong><br><br>
                Condition du locataire : <strong style="color: red;"><?= $cohabitation['votre_condition'] ?></strong><br><br>  
                Loyer : <strong><?= $cohabitation['loyer'] ?> FCFA/mois</strong><br><br>

            </h5>
            </li>
            <li class="d-flex align-items-center gap-04">
              
              <p><span></span></p>
            </li>
          </ul>
        </div>
       
      </section>

      
      

     

      

    </section>
    <!-- details-body end -->

    <!-- details-footer start -->
    <section class="details-footer d-flex align-items-center justify-content-between gap-8 w-100">
       
     
      <a href="tel:<?= $cohabitation['numero'] ?>">Appel</a>

      <a href="https://wa.me/<?= $cohabitation['numero'] ?>?text=Bonjour✌️, je vous contacte via l'application SavoireCampus pour une demande de colocation. Est-ce que l'offre est toujour disponible?" target="_blank">whatsapp</a>
    </section>
    <!-- details-footer end -->
   

  </main>
   <?php } ?>

   <?php }else{ ?>


<?php if(isset($formation) && !empty($formation)){?>
  <main class="details vacation-details">
    <!-- banner start -->
    
    <section class="banner position-relative">
      <img src="../Formation/<?= $formation['fichier'] ?>" alt="Banner" class="w-100  img-fluid" style="height: 500px;" >
      
      <!-- title -->
      <div class="page-title">
        <?php
                if(isset($_GET['token_validation1'])){ ?>
        <a href="mes-activité">
        <?php }else if($res['role']=="1"){ ?>
          <a href="admin-formation">
        <?php }else{?>
          <a href="formation">
        <?php }?>
        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
          <img src="assets/svg/arrow-left-black.svg" alt="arrow">
        </button>
      </a>
        <h3 class="main-title" style="color:black;"> Details la Formation</h3>
      </div>
    </section>
    <!-- banner end -->

    <!-- details-body start -->
    <section class="details-body">
      <!-- details-title -->
      <section class="d-flex align-items-center gap-8 details-title">
        <div class="flex-grow">
          <h3><?= $formation['nom'] ?></h3>
          <ul class="d-flex align-items-center gap-8">
            <li class="d-flex align-items-center gap-04">
              <img src="assets/svg/map-marker.svg" alt="icon">
              <p>Lieux: <?= $formation['lieu'] ?> et débute le <?= $formation['date1'] ?> à <?= $formation['heure'] ?></p>
            </li>
            <li class="d-flex align-items-center gap-04">
              
              <p><span></span></p>
            </li>
          </ul>
        </div>
        <span class="d-flex align-items-center justify-content-center rounded-full shrink-0">
          <img src="assets/svg/heart-red-light.svg" alt="">
        </span>
      </section>

      <!-- details-info -->
      <section class="details-info pt-32 pb-16">
        <div class="title">
          <h4>Details</h4>
        </div>
        <p><?= $formation['contenu'] ?></p>
      </section>

       <!-- details-info -->
      <section class="details-info pt-32 pb-16">
        <div class="title">
          <h4 style="color:red;">Condition</h4>
        </div>
        <?php 
        if($formation['filière'] =="" ){ ?>
        <p>Être un étudiant de l'<?= $formation['université'] ?></p>
      <?php }else{?>
        <p>Être un étudiant de l'<?= $formation['université'] ?> en filière <?= $formation['filière'] ?></p>
      <?php }?>
      </section>

     

      

    </section>
    <!-- details-body end -->

    <!-- details-footer start -->
    <section class="details-footer d-flex align-items-center justify-content-between gap-8 w-100">
       <?php
                if($formation['prix']==""){ ?>
               
      <p style="color:green;">Gratuite<span></span></p>
      <?php }else{ ?>
      <p><?= $formation['prix'] ?> FCFA<span></span></p>
      <?php } ?>

      <a href="tel:<?= $formation['numero'] ?>" target="_blank"><center>joindre la formation</center></a>
    </section>
    <!-- details-footer end -->
   

  </main>
   <?php } ?>

   <?php  if(isset($_GET['id_cohabitation'])){?>

   <?php }else if(isset($marcher) && !empty($marcher)){ ?>
  

  <main class="details vacation-details">
    <!-- banner start -->
    
    <section class="banner position-relative">
      <img src="../Article/<?= $marcher['photo'] ?>" alt="Banner" class="w-100  img-fluid" style="height: 500px;" >
      
      <!-- title -->
      <div class="page-title">
        <?php
                if(isset($_GET['token_validation4'])){ ?>
        <a href="mes-activité">
        <?php }else if($res['role']=="1"){ ?>
          <a href="admin-article">
        <?php }else{?>
          <a href="article">
        <?php }?>
        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
          <img src="assets/svg/arrow-left-black.svg" alt="arrow">
        </button>
      </a>
        <h3 class="main-title" style="color:black;"> Details du produit</h3>
      </div>
    </section>
    <!-- banner end -->

    <!-- details-body start -->
   <section class="details-body">
      <!-- details-title -->
      <section class="d-flex align-items-center gap-8 details-title">
        <div class="flex-grow">
          <h3><?= $marcher['produit'] ?></h3><br>
          <ul class="d-flex align-items-center gap-8">
            <li class="d-flex align-items-center gap-04">
              <h5>
                Nom du vendeur: <strong><?= $marcher['nom'] ?></strong><br><br>
                Prénom : <strong><?= $marcher['prenom'] ?></strong><br><br>Université : <strong><?= $marcher['université'] ?></strong><br><br>
                Numéro de téléphone : <strong>+226<?= $marcher['numero'] ?></strong><br><br>
                Qualité du produit : <strong><?= $marcher['qualité'] ?></strong><br><br>
                Prix : <strong><?= $marcher['prix'] ?> FCFA</strong><br><br>
                  
                

            </h5>
            </li>
            <li class="d-flex align-items-center gap-04">
              
              <p><span></span></p>
            </li>
          </ul>
        </div>
       
      </section>


      <!-- details-info -->
      <section class="details-info pt-32 pb-16">
        <div class="title">
          <h4 style="color:red;">NB: ne faite aucune transaction avant d'avoir le produit ou l'article en mains</h4>
        </div>
       
      </section>

      
     

      

    </section>
    <!-- details-body end -->

    <!-- details-footer start -->
    <section class="details-footer d-flex align-items-center justify-content-between gap-8 w-100">
       
      
      
      <a href="tel:<?= $marcher['numero'] ?>" target="_blank">Appel</a>
      <a href="https://wa.me/+226<?= $marcher['numero'] ?>" target="_blank">Whatsapp</a>
    </section>
    <!-- details-footer end -->
   

  </main>
   <?php } ?>
    


<?php if(isset($jobs) && !empty($jobs)){?>
  <main class="details vacation-details">
    <!-- banner start -->
    
    <section class="banner position-relative">
      <img src="../logo/3.jpg" alt="Banner" class="w-100  img-fluid" style="height: 500px;" >
      
      <!-- title -->
      <div class="page-title">
        <?php
                if(isset($_GET['id_jobs'])){ ?>
        <a href="jobs">
        
        <?php }?>
        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
          <img src="assets/svg/arrow-left-black.svg" alt="arrow">
        </button>
      </a>
        <h3 class="main-title" > Détail</h3>
      </div>
    </section>
    <!-- banner end -->

    <!-- details-body start -->
    <section class="details-body">
      <!-- details-title -->
      <section class="d-flex align-items-center gap-8 details-title">
        <div class="flex-grow">
          <h3 style="text-transform:uppercase;"><?= $jobs['nom'] ?></h3>
          <ul class="d-flex align-items-center gap-8">
            <li class="d-flex align-items-center gap-04">
              <img src="assets/svg/map-marker.svg" alt="icon">
              <p>Lieu: <?= $jobs['lieu'] ?> </p>
            </li>
            <li class="d-flex align-items-center gap-04">
              
              <p><span></span></p>
            </li>
          </ul>
        </div>
        <span class="d-flex align-items-center justify-content-center rounded-full shrink-0">
          <img src="assets/svg/heart-red-light.svg" alt="">
        </span>
      </section>

      <!-- details-info -->
      <section class="details-info pt-32 pb-16">
        <div class="title">
          <h4>Détails</h4>
        </div>
        <p><?= $jobs['contenu'] ?></p>
      </section>

       <!-- details-info -->
      <section class="details-info pt-32 pb-16">
        <div class="title">
          <h4 style="color:red;">Conditions à respectez</h4>
        </div>
        <?php 
        if($jobs['conditions'] =="" ){ ?>
        <p><?= $jobs['conditions'] ?></p>
      <?php }else{?>
        <p><?= $jobs['conditions'] ?></p>
      <?php }?>
      </section>

     

      

    </section>
    <!-- details-body end -->

    <!-- details-footer start -->
    <section class="details-footer d-flex align-items-center justify-content-between gap-8 w-100">
       <?php
                if($jobs['salaire']==""){ ?>
               
      <p style="color:green;">Pas de salaire<span></span></p>
      <?php }else{ ?>
      <p style="color:green;"><?= $jobs['salaire'] ?> FCFA<span>/mois</span></p>
      <?php } ?>

      <a href="tel:+226<?= $jobs['numero'] ?>" target="_blank"><center>je suis partant</center></a>
    </section>
    <!-- details-footer end -->
   

  </main>
   <?php } ?>
   <?php } ?>





  
   
  <!-- jquery -->
  <script src="assets/js/jquery-3.6.1.min.js"></script>

  <!-- bootstrap -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!-- jquery ui -->
  <script src="assets/js/jquery-ui.js"></script>

  <!-- mixitup -->
  <script src="assets/js/mixitup.min.js"></script>

  <!-- gasp -->
 

  <!-- swiper -->
  <script src="assets/js/swiper-bundle.min.js"></script>

  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>



  <!-- script -->
  <script src="assets/js/script.js"></script>

</body></html>
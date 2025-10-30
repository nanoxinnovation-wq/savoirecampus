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

  <!-- home -->
  <link rel="stylesheet" href="assets/css/explore.css">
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
 
  <main class="explore">
    <!-- search start -->
    <section class="search py-12">
      <form action="#">
        <div class="form-inner w-100 d-flex align-items-center gap-8 radius-24">
          <img src="assets/svg/search.svg" alt="search" class="shrink-0">
          <input type="search" class="input-search input-field" placeholder="Search...">
          
        </div>
      </form>
    </section>
    <!-- search end -->

   <!-- all-place start -->
<section class="all-place py-12">
   <!-- page-title -->
   <?php 

if($res['abonement']==""){
   echo "<br><br><br><br><br><br>
   <div style='text-align: center;'>
     <h2>Veuillez activer votre abonnement SavoireCampus pour accéder aux offres de Formation</h2>
     <br>
     <button type='button' class='btn-primary' data-bs-toggle='modal' data-bs-target='#reviewModal'>
       S'abonner maintenant
     </button>
   </div>";
}else{
  ?>
  <!-- places -->
  <div id="place-cards" class="grid">

<?php 
$cours=$db->prepare('SELECT * FROM cours WHERE université=? AND validation=? ORDER BY id DESC');
$cours->execute([$res['université'], "1"]);
$cours=$cours->fetchAll();
if($cours){
 foreach ($cours as $key ) {
     
     echo "
     <!-- item-1 -->
        <div class='place-card mix popular frequent'>
          <a href='detail-formation?id_formation=". $key['id_produit']."&token_validation=". bin2hex(random_bytes(24)) ."'>

            <div class='image position-relative'>
              <img src='../Formation/".$key['fichier']."' width='90' height='90' style='height:150px;' alt='".$key['nom']."' class='img-fluid w-100 overflow-hidden radius-8'>
              <span class='d-flex align-items-center justify-content-center rounded-full'>
                <img src='assets/svg/heart-red.svg' alt='icon'>
              </span>
            </div>

            <div class='content'>
              <h4 style='text-transform:uppercase'>".$key['nom']."</h4>
              <p class='d-flex align-items-center gap-04 location'>
                <img src='assets/svg/map-marker.svg' alt='icon'>Lieux :
                ".$key['lieu']."
              </p>
              <div class='price d-flex align-items-center justify-content-between'>
                <h3 style='white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 72px; color: green;'>".$key['type_de_formation']."</h3>
                <p class='d-flex align-items-center gap-04'>
                  <img src='assets/svg/star-yellow.svg' alt='icon'>
                 <span>(".rand(1007,9856)." vues)</span>
                </p>
              </div>
            </div>

          </a>
        </div>
 ";}

}else{?>

  </div>
  <center><br><br><br><br><br>
      <img src="../logo/18.jpg"><br><br>
    <h5><strong>Aucune formation disponible actuellement.Restez connecté(e)!</strong></h5>
  </center>

<?php  
}
}
?>
</section>

    <!-- all-place end -->
  </main>

   <!-- bottom navigation start -->
  <footer class="bottom-nav">
    <ul class="d-flex align-items-center justify-content-around w-100 h-100">
      <li>
        <a href="home">
          <img src="assets/svg/bottom-nav/home.svg" alt="Accueil">
        </a>
      </li>
      <li>
        <a href="#">
          <img src="assets/svg/menu/training-active.svg" alt="Cours">
        </a>
      </li>
      <li>
        <a href="article">
       <img src="assets/svg/menu/shop-light.svg" alt="Shop">
        </a>
      </li>
      <li>
        <a href="devoir">
          <img src="assets/svg/menu/student.svg" alt="Devoir">
        </a>
      </li>
      <li>
        <a href="paramètre">
          <img src="assets/svg/bottom-nav/profile.svg" alt="Profil">
        </a>
      </li>
    </ul>
  </footer>
  <!-- bottom navigation end -->

  <!-- service modal start -->
  <div class="modal fade reviewModal bottomModal" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="modal-close rounded-full" data-bs-dismiss="modal" aria-label="Close">
            <img src="assets/svg/close-black.svg" alt="Close">
          </button>
          <h1 class="modal-title">Abonnement SavoireCampus</h1>
        </div>
        <div class="modal-body">
          
<div class="msg">
            <center>
            <img src="../logo/images.png" alt="Icône déverrouillée" style="color:green;border-radius: 15px;" width="100" height="100">
   <h4>Veuillez composer le code suivant : <strong style="color:green">  *144*10*56229932*1200#</strong > Pour activer votre abonnement SavoireCampus, l’activation se fera  au cours des heures qui suivent.
 si vous avez utilisé un numéro différent de celui indiqué lors de la création du compte, merci de bien vouloir faire une capture d’écran du paiement et l’envoyer au +226 56 60 39 13. </h4></center>
          </div>
          
        </div>
      </div>
    </div>
  </div>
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
</body>
</html>
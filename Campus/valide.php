<?php 


require('../server/db.php');
if(!isset($_SESSION['id_unique'])){
  header('location:../auth/index');
  exit;
}
$res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
$res->execute([$_SESSION['id_unique'],$_SESSION['token']]);
$res=$res->fetch();



// verifions si l'étudiant a bien remplie le champs filiére et activité
if(empty($res['filière']) || empty($res['activité'])){
  header('location:../auth/information');
  exit;
}



$jour=$res['abonement'];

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

  <!-- common -->
  <link rel="stylesheet" href="assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="assets/css/animations.css">

  <!-- welcome -->
  <link rel="stylesheet" href="assets/css/welcome.css">
  <script type="text/javascript">
    
    
  </script>
</head>

<body class="scrollbar-hidden">
 <section class="wrapper dz-mode">
    <!-- menu -->
    <div class="menu">
      <a href="paramètre">
          <img src="assets/svg/menu/profile-white.svg" alt="icon">
        </a>
      <div class="btn-grp d-flex align-items-center gap-16">
        <label for="mode-change" class="mode-change d-flex align-items-center justify-content-center">
          <input type="checkbox" id="mode-change">
          <img src="assets/svg/menu/sun-white.svg" alt="icon" class="sun">
          <img src="assets/svg/menu/moon-white.svg" alt="icon" class="moon">
        </label>
        
      </div>
    </div>
    <div class="m-menu__overlay"></div>
   
    <!-- end main menu -->
  </section>

<br>
<br>

  <main>
    <!-- onboarding start -->
    <section class="onboarding">
      <div class="swiper onboarding-swiper">
        <div class="swiper-wrapper">
        

          <!-- item-4 -->
          <div class="swiper-slide">
            <div class="image position-relative">
              <img src="../logo/2.jpg" alt="Slide" class="w-100 h-100 object-fit-cover">
            </div>
            <div class="content text-center">
              <input type="hidden" id="valide" value="validé" name="">
              <h2>Félicitations ! Votre abonnement à Savoir Campus a bien été activé. Il restera valide pendant 365 jours et expirera précisément le <?= $jour ?>.</h2>
<p>Nous vous remercions sincèrement pour votre confiance et votre engagement envers notre plateforme.</p>
<br>

              <div id="bouton">
                    <a href="#" onclick="valide()" class="btn-primary">Validé</a>
          </div>
             
            </div>
          </div>
        </div>

      </div>

     
    </section>
    <!-- onboarding end -->
  </main>
 <script type="text/javascript">
     function valide(){
      var valide = document.getElementById('valide').value;
      var xhr = new XMLHttpRequest();
      xhr.open("POST", '../server/valide.php', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
          var error = xhr.responseText;
            console.log(error)    

          if(error==="ok"){
            document.getElementById('bouton').style.display='none';
            setTimeout(()=>{
              location.href='home';
            },1000)
          }
        }
      }
      var data = 'valide=' + encodeURIComponent(valide) 
      xhr.send(data);
  

     
    }

  
  </script>
  <!-- jquery -->
  <script src="assets/js/jquery-3.6.1.min.js"></script>

  <!-- bootstrap -->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!-- jquery ui -->
  <script src="assets/js/jquery-ui.js"></script>

  <!-- mixitup -->
  <script src="assets/js/mixitup.min.js"></script>

  <!-- gasp -->
  <script src="../../../ajax/libs/gsap/3.12.3/gsap.min.js"></script>

  <!-- draggable -->
  <script src="../../../ajax/libs/gsap/3.12.3/Draggable.min.js"></script>

  <!-- swiper -->
  <script src="assets/js/swiper-bundle.min.js"></script>

  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>

  <!-- google-map api -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB3vI4IQqzxRU1449lbIHThUb2gCeDW47w&callback=initMap" type="text/javascript"></script>
  <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCodvr4TmsTJdYPjs_5PWLPTNLA9uA4iq8&callback=initMap"
    type="text/javascript"></script> -->

  <!-- script -->
  <script src="assets/js/script.js"></script>
</body>

</html>
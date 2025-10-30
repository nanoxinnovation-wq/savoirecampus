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
  
 

  <main class="ticket">
    <!-- page-title -->
    <div class="page-title">
      <h3 class="main-title">Tontine entre étudiant</h3>
    </div>

    <!-- tab -->
    <section class="ticket-tab">
      <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="booked-tab-pane" role="tabpanel" aria-labelledby="booked-tab" tabindex="0">

<?php 
if($res['abonement']==""){
   echo "<br><br><br><br><br><br>
   <div style='text-align: center;'>
     <h2>Veuillez activer votre abonnement SavoireCampus pour accéder aux offres de Tontine</h2>
     <br>
     <button type='button' class='btn-primary' data-bs-toggle='modal' data-bs-target='#reviewModal'>
       S'abonner maintenant
     </button>
   </div>";
}else{
$cours=$db->prepare('SELECT * FROM devoir WHERE université=? AND filière=? AND niveau=? AND sessions=?');
$cours->execute([$res['université'],$res['filière'],$res['niveau'],"S3,Session de Rattrapage"]);
$cours=$cours->fetchAll();
if($cours){
 foreach ($cours as $key ) {
     
     echo "
       
         <!-- debu de la carte -->
          <div class='ticket-card history radius-8'>
            <!-- card-title -->
            <div class='card-title d-flex align-items-center justify-content-between'>
              <h6>Correction</h6>
              <span>".mb_strtoupper($key['correction'],'UTF-8')."</span>
            </div>

            <!-- card-item -->
            <div class='card-item d-flex align-items-center gap-16 w-100'>
              <div class='image shrink-0 overflow-hidden radius-8'>
                <img src='../logo/pdf.png' alt='Place' class='img-fluid w-100 h-100 object-fit-cover'>
              </div>
      
              <div class='content flex-grow'>
                <h4>".$key['nom']."</h4>
                <p class='d-flex align-items-center gap-04 location mt-04'>
                  <img src='assets/svg/map-marker.svg' alt='icon'>
                  ".$key['université']." 
                </p>
                <p class='rating d-flex align-items-center gap-04 mt-16'>
                  <span>(".$key['sessions'].")</span><br>
                  
                </p>
                <p class='rating d-flex align-items-center gap-04 mt-16'>
                  <img src='assets/svg/star-yellow.svg' alt='icon'>
                 <span>(".rand(2007,98569)." Vue)</span>
                </p>
              </div>
            </div>

            <!-- card-footer -->
            <div class='card-footer'>
              
              <a href='../Fichier/".$key['fichier']."'>Ouvrir le document</a>
            </div>

          </div>

          

          
        </div>

       " ;
 }

}else{?>
     <center><br><br><br><br><br>
      <img src="../logo/14.jpg"><br><br>
<h5><strong>Cette page est actullement en cours de construction.</strong></h5>
</center>
 <?php   }
}
?>


      <!-- fin de la carte -->   
      </div>
    </section>
  </main>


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
            <img src="../logo/images.png" alt="Icône déverrouillée" style="color:green;border-radius: 15px;" width="100" height="100">
    <h4>Veuillez composer le code suivant : <strong style="color:green"> *144*10*06032881*1200# ou *144*10*56229932*1200#</strong > Pour activer votre abonnement SavoireCampus, l’activation se fera  au cours des heures qui suivent.
 si vous avez utilisé un numéro différent de celui indiqué lors de la création du compte, merci de bien vouloir faire une capture d’écran du paiement et l’envoyer au +226 56 60 39 13. </h4></center>
          </div>
          
        </div>
      </div>
    </div>
  </div>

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
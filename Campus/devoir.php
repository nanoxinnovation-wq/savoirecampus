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
      <h3 class="main-title">Ancien Devoirs</h3>
    </div>

    <!-- tab -->
    <section class="ticket-tab">
      <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="booked-tab-pane" role="tabpanel" aria-labelledby="booked-tab" tabindex="0">

<?php 
if($res['abonement']==""){
    echo "<br><br><br><br><br><br>
   <div style='text-align: center;'>
     <h2>Veuillez activer votre abonnement SavoireCampus pour accéder aux anciens sujets</h2>
     <br>
     <button type='button' class='btn-primary' data-bs-toggle='modal' data-bs-target='#reviewModal'>
       S'abonner maintenant
     </button>
   </div>";
}else{
$cours=$db->prepare('SELECT * FROM devoir WHERE université=? AND filière=? AND niveau=? ORDER BY id DESC');
$cours->execute([$res['université'],$res['filière'],$res['niveau']]);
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
            <div class='card-footer'>"
            ?>
              
              <a href='#' class='ouvrir-pdf' data-file='../Fichier/<?= $key['fichier'];?>'>Ouvrir le document</a>
              <?php echo "
            </div>

          </div>

          

          
        </div>

       " ;
 }

}else{?>
      <center><br><br><br><br><br>
      <img src="../logo/6.jpg">
<h5><strong>Pas encore d'anciens devoirs en ligne, ça arrive bientôt!</strong></h5>
</center>
 <?php   }
}
?>
<div id="pdfModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.95); z-index:10000;">
    
    <!-- Bouton fermer visible et stylé -->
    <button id="closePdf" style="
        position:absolute;      /* position par rapport à la modale */
        top:20px;               /* distance depuis le haut */
        right:20px;             /* distance depuis la droite */
        font-size:28px;
        color:white;
        background-color:red;   /* fond rouge */
        border:none;
        border-radius:50%;      /* rond */
        width:45px;
        height:45px;
        cursor:pointer;
        z-index:10001;
        box-shadow: 0 2px 5px rgba(0,0,0,0.5);
        transition: transform 0.2s, background-color 0.2s;
    " 
    onmouseover="this.style.transform='scale(1.1)'; this.style.backgroundColor='#cc0000';" 
    onmouseout="this.style.transform='scale(1)'; this.style.backgroundColor='red';"
    >&times;</button>

    <!-- Container scrollable pour PDF -->
    <div id="pdfContainer" style="width:100%; height:100%; overflow-y:auto; display:flex; flex-direction:column; align-items:center; padding:10px; box-sizing:border-box;"></div>
</div>


<script>
const closeBtn = document.getElementById('closePdf');
const pdfModal = document.getElementById('pdfModal');
const pdfContainer = document.getElementById('pdfContainer');

closeBtn.addEventListener('click', () => {
    pdfModal.style.display = 'none';
    pdfContainer.innerHTML = ''; // vider le PDF
});
</script>

<script type="module">
import * as pdfjsLib from '../pdf_lib/pdf.js';
pdfjsLib.GlobalWorkerOptions.workerSrc = '../pdf_lib/pdf.worker.js';

const pdfContainer = document.getElementById('pdfContainer');

// Fonction pour ouvrir le PDF
async function openPDF(file) {
    pdfContainer.innerHTML = '';
    const pdfDoc = await pdfjsLib.getDocument(file).promise;

    for (let i = 1; i <= pdfDoc.numPages; i++) {
        const page = await pdfDoc.getPage(i);
        const viewport = page.getViewport({ scale: 2 }); // Scale pour lisibilité

        const canvas = document.createElement('canvas');
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        canvas.style.marginBottom = '20px';
        canvas.style.maxWidth = '100%';
        canvas.style.height = 'auto';

        const ctx = canvas.getContext('2d');
        await page.render({ canvasContext: ctx, viewport: viewport }).promise;

        pdfContainer.appendChild(canvas);
    }
}

// Lien pour ouvrir PDF
document.querySelectorAll('.ouvrir-pdf').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const file = link.dataset.file;
        document.getElementById('pdfModal').style.display = 'block';
        openPDF(file);
    });
});

// Fermer modale
document.getElementById('closePdf').addEventListener('click', () => {
    document.getElementById('pdfModal').style.display = 'none';
    pdfContainer.innerHTML = '';
});

// Zoom avec pinch sur mobile (touch)
let scale = 2;
let initialDistance = null;
pdfContainer.addEventListener('touchstart', (e) => {
    if (e.touches.length === 2) {
        initialDistance = Math.hypot(
            e.touches[0].pageX - e.touches[1].pageX,
            e.touches[0].pageY - e.touches[1].pageY
        );
    }
});
pdfContainer.addEventListener('touchmove', (e) => {
    if (e.touches.length === 2 && initialDistance) {
        const currentDistance = Math.hypot(
            e.touches[0].pageX - e.touches[1].pageX,
            e.touches[0].pageY - e.touches[1].pageY
        );
        let newScale = scale * (currentDistance / initialDistance);
        if (newScale < 1) newScale = 1;
        if (newScale > 3) newScale = 3;
        // Pour performance, on peut recharger PDF avec newScale si nécessaire
        // Mais attention, re-rendering lourd sur mobile
    }
});
pdfContainer.addEventListener('touchend', () => {
    initialDistance = null;
});


</script>

      <!-- fin de la carte -->   
      </div>
    </section>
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
        <a href="formation">
          <img src="assets/svg/menu/training.svg" alt="formation">
        </a>
      </li>
      <li>
        <a href="article">
       <img src="assets/svg/menu/shop-light.svg" alt="Shop">
        </a>
      </li>
      <li>
        <a href="#">
          <img src="assets/svg/menu/student-active.svg" alt="Devoir">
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
    <h4>Veuillez composer le code suivant : <strong style="color:green">*144*10*56229932*1200#</strong > Pour activer votre abonnement SavoireCampus, l’activation se fera  au cours des heures qui suivent.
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
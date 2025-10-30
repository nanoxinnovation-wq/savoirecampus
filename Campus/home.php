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
  <link rel="stylesheet" href="assets/css/home.css">
  <script type="text/javascript">
    if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('../service-worker.js')
        .then(registration => {
          console.log('Service Worker enregistré avec succès:', registration.scope);
        })
        .catch(error => {
          console.error('Erreur lors de l\'enregistrement du Service Worker:', error);
        });
    });
  }
  
  if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('../service-worker.js')
      .then(reg => console.log('SW enregistré', reg))
      .catch(err => console.error('SW échec', err));
  });
}

  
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
  

  <main class="home">
    <!-- menu, side-menu start -->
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
     
    </section>
    <!-- menu, side-menu end -->

    <!-- info start -->
    <section class="info d-flex align-items-start justify-content-between pb-12">
      <div class="d-flex align-items-center justify-content-between gap-14">
        <div class="image shrink-0 rounded-full overflow-hidden">
          <img src="../logo/1.svg" alt="avatar" class="w-100 h-100 object-fit-cover">
        </div>
        <div>
          <h3 style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 200px"><?= $res['nom']; ?>, <?= $res['prenom']; ?></h3>
          <p class="d-flex align-items-center gap-04">
            <img src="assets/svg/map-marker.svg" alt="icon">
            <?= $res['université']; ?>
          </p>
        </div>
      </div>

      <ul class="d-flex align-items-center gap-16">
        <li>

          <a href="" class="d-flex align-items-center justify-content-center rounded-full position-relative">
            <img src="assets/svg/bell-black.svg" alt="icon">
            <span class="dot"></span>
          </a>
        </li>
        <?php
        $res1=$db->prepare('SELECT id_unique FROM parainage WHERE id_unique=? ');
         $res1->execute([$_SESSION['id_unique']]);
         $res1=$res1->fetchAll();
          $res=$db->prepare('SELECT * FROM utilisateur WHERE id_unique=? ');
         $res->execute([$_SESSION['id_unique']]);
         $res=$res->fetch();
         if($res['abonement'] !=""){ 
         if($res1){ ?>
      <?php }else{ ?>
        <li>
          <a href="parain" class="d-flex align-items-center justify-content-center rounded-full position-relative">
            <img src="assets/svg/menu/affiliate.svg" alt="icon">
           
          </a>
        </li>
      <?php 
    }
  } ?>
      </ul>
    </section>
    <!-- info end -->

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

    <!-- service start -->
    <section class="service py-12">
      <!-- item 1 -->
      <a href="formation">
        <figure class="item text-center">
          <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
            <img src="../logo/cours.png" width="40" height="40" alt="airport" class="img-fluid backface-hidden">
          </div>
          <figcaption>Formations</figcaption>
        </figure>
      </a>

      <!-- item 2 -->
      <a href="cohabitation">
        <figure class="item text-center">
          <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
            <img src="../logo/habita.png" width="40" height="40" alt="car" class="img-fluid backface-hidden">
          </div>
          <figcaption>Cohabitations</figcaption>
        </figure>
      </a>

      <!-- item 3 -->
      <a href="devoir">
        <figure class="item text-center">
          <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
            <img src="../logo/devoir.png" width="40" height="40" alt="hotel" class="img-fluid backface-hidden">
          </div>
          <figcaption>Devoirs</figcaption>
        </figure>
      </a>

      <!-- item 4 -->
      <figure class="item text-center" data-bs-toggle="modal" data-bs-target="#serviceModal">
        <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
          <img src="assets/images/home/category.png" alt="category" class="img-fluid backface-hidden">
        </div>
        <figcaption>Plus</figcaption>
      </figure>
    </section>
    <!-- service end -->

  

  <section class="budget pt-12" id="sessioncours">
      <!-- title -->
      <div class="title d-flex align-items-center justify-content-between">
        <h2 class="shrink-0">Quelques formation pour vous</h2>
        <a href="formation" class="shrink-0 d-inline-block">Tout voir</a>
      </div>

      <ul id="cours">
        <?php 


    $cours = $db->prepare('SELECT * FROM cours WHERE université=?  LIMIT 4');
    $cours->execute([$res['université']]);
    $cours = $cours->fetchAll();

    if ($cours) {
        foreach ($cours as $key) {
          if(isset($key['prix']) && empty($key['prix'])){
            $prix="Gratuit";
          }else{
            $prix=$key['prix']." FCFA";
          }
          if(isset($key['filière']) && empty($key['filière'])){
            $contenu=$key['contenu'];
          }else{
             $contenu="Formation réservé uniquement <br> au etudiant    en ".$key['filière'];
          }
            echo "
            <!-- item -->
            <li>
              <a href='detail-formation?id_formation=". $key['id_produit']."&token_validation=". bin2hex(random_bytes(24)) ."'  class='d-flex align-items-center gap-12'>
                <div class='image shrink-0 overflow-hidden radius-8'>
                  <img src='../Formation/".$key['fichier']."' alt='PDF' class='img-fluid w-100 h-100 object-fit-cover'>
                </div>

                <div class='content shrink-0 d-flex align-items-center gap-12 justify-content-between flex-grow'>
                  <div>
                    <h4 style='white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px;text-transform:uppercase'>".$key['nom']."</h4>
                    <h5 style='white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px'>$contenu</h5>
                    <p class='d-flex align-items-center gap-8 location'>
                      <img src='assets/svg/map-marker.svg' alt='icon'>Lieux : 
                      ".$key['lieu']."
                    </p>

                  </div>
                   <p class='price'><span style='color:green;'>$prix</span></p>
                </div>
              </a>
            </li>";
        }
    }else{?>
 <center>
<h5>Aucune formation n’est disponible pour le moment.</h5>
</center>
   <?php }

?>
 

       
      </ul>
    </section>

<hr>
    <section class="budget pt-12" id="sessiondevoir"  >
      <!-- title -->
      <div class="title d-flex align-items-center justify-content-between">
        <h2 class="shrink-0">Quelques Anciens Devoirs</h2>
        <a href="devoir" class="shrink-0 d-inline-block">Tout voir</a>
      </div>

      <ul id="devoir">
      <?php 

    $res = $db->prepare('SELECT * FROM utilisateur WHERE id_unique=? AND token=?');
    $res->execute([$_SESSION['id_unique'], $_SESSION['token']]);
    $res = $res->fetch();

    $cours = $db->prepare('SELECT * FROM devoir WHERE université=? AND filière=? AND niveau=? LIMIT 4');
    $cours->execute([$res['université'], $res['filière'],$res['niveau']]);
    $cours = $cours->fetchAll();

    if ($cours) {
        foreach ($cours as $key) {
            echo "
            <!-- item -->
            <li>"
            ?>
              <a href="#" class="ouvrir-pdf" data-file='../Fichier/<?= $key['fichier']; ?>' class='d-flex align-items-center gap-12'>
                  <?php echo "
                <div class='image shrink-0 overflow-hidden radius-8'>
                  <img src='../logo/pdf.png' alt='PDF' class='img-fluid w-70 h-70 object-fit-cover'>
                </div>

                <div class='content shrink-0 d-flex align-items-center gap-12 justify-content-between flex-grow'>
                  <div>
                   <h4>".$key['nom']."</h4>
                    <h5>Filière: ".$key['filière']."</h5>
                    <p class='d-flex align-items-center gap-8 location'>
                      <img src='assets/svg/map-marker.svg' alt='icon'>
                      ".$key['université']."
                    </p>
                  </div>
                </div>
              </a>
            </li>";
        }
    }else{?>
    <center>
<h5>Aucun fichier PDF n’est disponible pour le moment.</h5>
</center>
   <?php }

?>      
      </ul>
    </section>
  </main>

   <!-- bottom navigation start -->
  <footer class="bottom-nav">
    <ul class="d-flex align-items-center justify-content-around w-100 h-100">
      <li>
        <a href="">
          <img src="assets/svg/bottom-nav/home-active.svg" alt="Accueil">
        </a>
      </li>
      <li>
        <a href="formation">
          <img src="assets/svg/menu/training.svg" alt="Cours">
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
  <div class="modal fade serviceModal bottomModal modalBg" id="serviceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="modal-close rounded-full" data-bs-dismiss="modal" aria-label="Close">
            <img src="assets/svg/close-black.svg" alt="Close">
          </button>
          <h1 class="modal-title">Plus de Services</h1>
        </div>
        <div class="modal-body">
          <!-- item 1 -->
          <a href="micro-service">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/micro.png" width="40" height="40" alt="airport" class="img-fluid backface-hidden">
              </div>
              <figcaption>Micro-service</figcaption>
            </figure>
          </a>

          <!-- item 2 -->
          <a href="ad-cv-lm">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
               <img src="../logo/cv.png" width="40" height="40" alt="car" class="img-fluid backface-hidden">
              </div>
              <figcaption>Rédaction CV & LM</figcaption>
            </figure>
          </a>

          <!-- item 3 -->
          <a href="devoir">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/devoir.png" width="40" height="40" alt="hotel" class="img-fluid backface-hidden">
              </div>
              <figcaption>Devoir</figcaption>
            </figure>
          </a>
          <!-- item 4 -->
          <a href="correction">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/coorection.png" width="40" height="40" alt="airport" class="img-fluid backface-hidden">
              </div>
              <figcaption>Correction</figcaption>
            </figure>
          </a>

          <!-- item 5 -->
          <a href="jobs">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/job.png" width="40" height="40" alt="car" class="img-fluid backface-hidden">
              </div>
              <figcaption>Jobs</figcaption>
            </figure>
          </a>

          <!-- item 6 -->
          <a href="cohabitation">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/habita.png" width="40" height="40" alt="hotel" class="img-fluid backface-hidden">
              </div>
              <figcaption>Cohabitation</figcaption>
            </figure>
          </a>

          <!-- item 7 -->
          <a href="tontinCash">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/marcher.png" width="40" height="40" alt="car" class="img-fluid backface-hidden">
              </div>
              <figcaption>Tontine</figcaption>
            </figure>
          </a>
<!-- Modale fullscreen -->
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
            

          

          <!-- item 6 -->
          <a href="covoiturage">
            <figure class="item text-center">
              <div class="image rounded-full d-flex align-items-center justify-content-center m-auto">
                <img src="../logo/moto.png" width="40" height="40" alt="hotel" class="img-fluid backface-hidden">
              </div>
              <figcaption>Moto entre camarades</figcaption>
            </figure>
          </a>
          
        
         
        
         

        </div>
      </div>
    </div>
  </div>
 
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
  <script src="assets/js/jquery-3.6.1.min.js"></script>
   <script src="../online.js"></script>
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
</body>
</html>
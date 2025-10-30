<?php 
require('../server/index.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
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

  <!-- profile -->
  <link rel="stylesheet" href="assets/css/profile.css">

  <script type="text/javascript">
    function getCookie(name) {
      let value = `; ${document.cookie}`;
      let pars = value.split(`; ${name}=`);
      if (pars.length === 2) return pars.pop().split(';').shift();
    }

    if (getCookie('6e1c1e0942289efc7f35b10478a46bca') && getCookie('94a08da1fecbb6e8b46990538c7b50b2')) {
    } else {
      location.href = '../auth/index'; 
    }
  </script>
</head>
<body class="scrollbar-hidden">

  <main class="user-profile">
    <!-- profile-heading start -->
    <section class="user-profile-heading d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-12">
        <div class="image rounded-full overflow-hidden shrink-0">
          <img src="../logo/1.svg" alt="avatar" class="img-fluid w-100 h-100 object-fit-cover">
        </div>
        <div>
          <h3 style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px">
            <?= $res['nom']; ?> <?= $res['prenom']; ?>
          </h3>
          <p class="d-flex align-items-center gap-04 location mt-04">
            <img src="assets/svg/map-marker.svg" alt="icon">
            <?= $res['université']; ?>
          </p>
        </div>
      </div>

      <a href="#" class="edit-info">
        <img src="assets/svg/edit.svg" alt="icon">
      </a>
    </section>
    <!-- profile-heading end -->

    <!-- user-personal start -->
    <section class="user-personal">
      <!-- Personal Info -->
      <div class="mt-32">
        <h4 class="mb-16">Informations personnelles</h4>
        <ul class="setting-list">
          <?php if($res['role'] == 1){ ?>
          <li>
            <a href="admin" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/shield.svg" alt="icon">
                <p>Administration</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <?php } ?>

          <?php 
          $formation=$db->prepare("SELECT id_produit FROM cours WHERE id_client=?");
          $formation->execute([$_SESSION['id_unique']]);
          $formation=$formation->fetchAll();
          $covoiturage=$db->prepare("SELECT id_unique FROM covoiturage WHERE id_unique1=?");
          $covoiturage->execute([$_SESSION['id_unique']]);
          $covoiturage=$covoiturage->fetchAll();

          $cohabitation=$db->prepare("SELECT id_unique FROM cohabitation WHERE id_unique=?");
          $cohabitation->execute([$_SESSION['id_unique']]);
          $cohabitation=$cohabitation->fetchAll();

          $marché=$db->prepare("SELECT id_unique FROM marché WHERE id_unique=?");
          $marché->execute([$_SESSION['id_unique']]);
          $marché=$marché->fetchAll();
          if(isset($formation) && !empty($formation) || isset($covoiturage) && !empty($covoiturage) || isset($cohabitation) && !empty($cohabitation)|| isset($marché) && !empty($marché)){ ?>
          <li>
            <a href="mes-activité" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/account-activity.svg" alt="icon">
                <p>Mes Activité</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <?php } ?>

          <li>
            <a href="information" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/information-circle.svg" alt="icon">
                <p>Infos sur mon compte</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>

          <?php if($res['abonement'] == "") { ?>
          <li>
            <a href="paiement" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/work.svg" alt="icon">
                <p>Paiement</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <?php } ?>
        </ul>
      </div>

      <!-- Security -->
      <div class="mt-32">
        <h4 class="mb-16">Sécurité</h4>
        <ul class="setting-list">
          <li>
            <a href="change-password" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/lock-close.svg" alt="icon">
                <p>Changer mon mot de passe</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <li>
            <a href="" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/bell-black.svg" alt="icon">
                <p>Notifications</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
        </ul>
      </div>

      <!-- General -->
      <div class="mt-32">
        <h4 class="mb-16">Général</h4>
        <ul class="setting-list">
          
          
          <li>
           
          <li>
            <li>
            <a href="divertissement" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/c.svg" alt="icon">
                <p>Divertissement</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <li>

            
          <li>
            <a href="micro-crédit" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/money.svg" alt="icon">
                <p>Micro-crédit</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <li>
<?php if($res['abonement'] != "") { ?>
            <li>
            <a href="autre" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/plus.svg" alt="icon">
                <p>Autres</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
        <?php } ?>
          <li>

            <a href="#" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/abuse.svg" alt="icon">
                <p>Signaler un abus</p>
              </div>
              <small>🔥</small>
            </a>
          </li>
        </ul>
      </div>

      <!-- About -->
      <div class="mt-32">
        <h4 class="mb-16">À propos</h4>
        <ul class="setting-list">
          <li>
            <a href="abonement-valide" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/shield-round.svg" alt="icon">
                <p>Mon abonnement</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <li>
            <a href="politique-condition" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/question.svg" alt="icon">
                <p>Politique & Conditions d'utilisation</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
          <li>
            <a href="deconnexion" onclick="valide(alert('Salut'))" class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-12 shrink-0">
                <img src="assets/svg/menu/logout.svg" alt="icon">
                <p class="mode-text">Déconnexion</p>
              </div>
              <img src="assets/svg/chevron-right.svg" alt="Icon">
            </a>
          </li>
        </ul>
      </div>
    </section>
    <!-- user-personal end -->
    <br>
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
        <a href="#">
          <img src="assets/svg/bottom-nav/profile-active.svg" alt="Profil">
        </a>
      </li>
    </ul>
  </footer>
  <!-- bottom navigation end -->

  <!-- JS -->
  <script src="assets/js/jquery-3.6.1.min.js"></script>
  <script src="../online.js"></script>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/jquery-ui.js"></script>
  <script src="assets/js/mixitup.min.js"></script>
  <script src="assets/js/swiper-bundle.min.js"></script>
  <script src="assets/js/jquery.datetimepicker.full.js"></script>

</body>
</html>

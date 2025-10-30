<?php 
require('../server/db.php');
if(isset($_SESSION['id_unique'])){
  header('location:../Campus/home');
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SavoireCampus</title>

  <!-- favicon -->
  <link rel="shortcut icon" href="../logo/logo1.png" type="image/x-icon">

  <!-- bootstrap -->
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">

  <!-- swiper -->
  <link rel="stylesheet" href="../assets/css/swiper-bundle.min.css">

  <!-- datepicker -->
  <link rel="stylesheet" href="../assets/css/jquery.datetimepicker.css">

  <!-- jquery ui -->
  <link rel="stylesheet" href="../assets/css/jquery-ui.min.css">

  <!-- common -->
  <link rel="stylesheet" href="../assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="../assets/css/animations.css">

  <!-- auth -->
  <link rel="stylesheet" href="../assets/css/auth.css">
  <script>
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
</script>


</head>
<body class="scrollbar-hidden">
  <main>
    <!-- signin-email start -->
    <section class="auth signin-email">
      <div class="page-title text-center"></div>
      <br><br>
      <div class="heading">
        <img src="../logo/logo1.png" width="100" height="100" alt="Logo">
        <h1 style="font-weight: bold;">Connexion</h1>
        <p>SavoireCampus – Votre réussite commence par une bonne préparation</p>
      </div>
      <div class="auth-form">
        <form action="#">
          <div class="d-flex flex-column gap-16">
            <strong id="err" style="color:red;font-weight: bold;"></strong>
            <div>
              <label for="numero">Numéro de téléphone</label>
              <input type="number" id="numero" placeholder="Entrez votre numéro de téléphone" class="input-field d-block">
               <strong id="nu" style="color:red;font-weight: bold;"></strong>
            </div>
            <div>
              <label for="mdp">Mot de passe</label>
              <div class="position-relative">
                <input type="password" id="mdp" data-pssws-shown="false" placeholder="Entrez votre mot de passe" class="input-psswd input-field d-block">
                <button type="button" class="eye-btn">
                  <span class="eye-off">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M19.1704 3.71413C19.4631 3.42862 19.9217 3.42862 20.2046 3.71413C20.4974 3.99964 20.4974 4.4722 20.2046 4.75771L18.4288 6.54952C19.8436 7.84907 21.0438 9.60149 21.9415 11.7083C22.0195 11.8954 22.0195 12.112 21.9415 12.2892C19.8534 17.1921 16.1358 20.1259 11.9987 20.1259H11.9889C10.1058 20.1259 8.30063 19.5056 6.71018 18.3735L4.81725 20.2834C4.67089 20.4311 4.4855 20.5 4.30011 20.5C4.11472 20.5 3.91957 20.4311 3.78297 20.2834C3.53903 20.0373 3.5 19.6435 3.69515 19.358L3.72442 19.3186L18.1556 4.75771C18.1751 4.73802 18.1946 4.71833 18.2044 4.69864C18.2239 4.67895 18.2434 4.65926 18.2532 4.63957L19.1704 3.71413ZM12.0013 3.88534C13.3966 3.88534 14.7529 4.22007 16.0018 4.85015L12.7429 8.13841C12.5087 8.09903 12.255 8.0695 12.0013 8.0695C9.84494 8.0695 8.09836 9.83177 8.09836 12.0075C8.09836 12.2635 8.12764 12.5195 8.16667 12.7558L4.55643 16.3984C3.5807 15.2564 2.7318 13.8781 2.05854 12.293C1.98049 12.1158 1.98049 11.8992 2.05854 11.7122C4.14662 6.80933 7.86419 3.88534 11.9916 3.88534H12.0013ZM15.2186 9.78855L14.1551 10.8617C14.3307 11.1964 14.4283 11.5902 14.4283 12.0037C14.4283 13.3525 13.3354 14.4551 11.9987 14.4551C11.5889 14.4551 11.1986 14.3567 10.8668 14.1795L9.80327 15.2526C10.4277 15.6759 11.1888 15.9319 11.9987 15.9319C14.1453 15.9319 15.8919 14.1696 15.8919 12.0037C15.8919 11.1865 15.6382 10.4186 15.2186 9.78855Z" fill="#9CA4AB"/>
                    </svg>
                  </span>
                  <span class="eye-on d-none">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.963 4C14.0059 4 16.1859 4.87833 18.1468 6.75853C19.5958 8.148 20.8498 9.93413 21.9097 12.1101C22.0197 12.3345 22.0297 12.6077 21.9367 12.8411C20.9488 15.3345 19.6418 17.2407 18.0158 18.5441C15.9399 20.2067 13.7489 21 11.999 21C10.026 21 8.26503 20.405 6.25907 18.6268C4.68211 17.2305 3.29514 15.339 2.09516 12.9601C2.03656 12.8437 2.00401 12.7128 2.00035 12.5789C1.99669 12.4449 2.02203 12.312 2.07416 12.1917C2.80815 10.4997 3.92512 8.8484 5.42109 7.23113C7.43805 5.05173 9.833 4 11.963 4ZM11.999 7.86013C9.851 7.86013 8.10903 9.89107 8.10903 12.3969C8.10903 14.9015 9.851 16.9325 11.999 16.9325C14.1479 16.9325 15.8889 14.9015 15.8889 12.3969C15.8889 9.8922 14.1479 7.86013 12 7.86013H11.999ZM11.999 9.46153C13.3889 9.46153 14.5159 10.7762 14.5159 12.3969C14.5159 14.0175 13.3889 15.3322 11.999 15.3322C10.609 15.3322 9.48201 14.0175 9.48201 12.3969C9.48201 10.7762 10.609 9.46153 11.999 9.46153Z" fill="#9CA4AB"/>
                    </svg>
                  </span>
                </button>
              </div>
              <strong id="md" style="color:red;font-weight: bold;"></strong>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-8">
                <input type="checkbox" checked="on" id="lremember" class="input-field-checkbox d-block">
                <label for="lremember" class="checkbox-label">Rappelle-toi de moi</label>
              </div>
              <a href="mdp" class="fs-14 fw-600 forgot-pass d-inline-block">Mot de passe oublié</a>
            </div>
          </div>
          <!-- Le bouton déclenche le modal grâce à data-bs-toggle -->
           <div id="bouton">
                    <a href="#" onclick="valide()" class="btn-primary">Connexion</a>
          </div>
          <div id="bouton1" style="display:none;">
                    <a  class="btn-primary">Vérification en cour..</a>
          </div>
        </form>
  
        <h6>Vous n'avez pas de compte ? <a href="inscription">Inscrivez-vous</a></h6>
      </div>
    </section>
    <!-- signin-email end -->
  </main>
  <center>
    <footer>
      &copy; 2025 JCDIGIT - Tous droits réservés
    </footer>
  </center>

  


<!-- Modal personnalisé (non Bootstrap) -->
<!-- Modal -->
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Connexion réussie et bienvenue sur SavoireCampus 😉</h4>
    <img src="../logo/logo2.png" alt="Icône déverrouillée" style="color:green;" width="100" height="100">
    
  </div>
</div>

  <!-- jquery -->
  <script type="text/javascript">
     function valide(){
     
      var mdp = document.getElementById('mdp').value;
      var numero = document.getElementById('numero').value;
      var xhr = new XMLHttpRequest();
      xhr.open("POST", '../server/connexion', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
          var error = xhr.responseText;
           console.log(error)
          // pour le numéro de téléphone
          if(error === "<center>Le numéro de téléphone est obligatoire!" || error === "<center>Votre numéro de téléphone doit contenir que des chiffres et non d'autre caractère"|| error==="<center>Le numéro de téléphone entrez est invalide!"){
            var nom = document.querySelector("#numero");
            var no = document.querySelector("#nu");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';


          }

          if(error === "<center>Le mot de passe est obligatoire!" || error === "<center>Le motde passe doit contenir au moins 6 caractères!"|| error==="<center>Le mot de passe entrez est trop long!"||error==="<center>Les deux mots de passe doivent être identique!"){
            var nom = document.querySelector("#mdp");
            var no = document.querySelector("#md");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';


          }

          if(error==="<center>Le numéro de téléphone ou le mot de passe est incorrect!"){

            var no = document.querySelector("#err");
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';

          }

          

          if(error==="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
        const info=localStorage.setItem('information','valide');
            setTimeout(()=>{
              location.href='../Campus/home';
            },2000)
          }
        }
      }
      var data = 'numero=' + encodeURIComponent(numero) +
                 "&mdp=" + encodeURIComponent(mdp);
      xhr.send(data);
  
      function resetUni(){
        var nom = document.querySelector("#numero");
        var no = document.querySelector("#nu");
        nom.style.border = "";
        no.innerHTML = "";
        document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';


      }
      setTimeout(resetUni, 4000);

      setTimeout(()=>{
        var nom = document.querySelector("#mdp");
        var no = document.querySelector("#md");
        nom.style.border = "";
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },4000)
  

      setTimeout(()=>{
        var no = document.querySelector("#err");
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },4000)
      

      

     
    }

   
  </script>
  <script src="../assets/js/jquery-3.6.1.min.js"></script>
  <!-- bootstrap -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <!-- jquery ui -->
  <script src="../assets/js/jquery-ui.js"></script>
  <!-- mixitup -->
  <script src="../assets/js/mixitup.min.js"></script>
  <!-- swiper -->
  <script src="../assets/js/swiper-bundle.min.js"></script>
  <!-- script -->
  <script src="../assets/js/script.js"></script>
</body>
</html>

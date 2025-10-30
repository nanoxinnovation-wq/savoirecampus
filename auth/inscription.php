<?php 
require('../server/db.php');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SavoirsCampus</title>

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

  <!-- welcome -->
  <link rel="stylesheet" href="../assets/css/welcome.css">

  <!-- auth -->
  <link rel="stylesheet" href="../assets/css/auth.css">
  <style type="text/css">
    /* Vous pouvez ajouter vos styles personnalisés ici */
  </style>
  <script>
  

   function getCookie(name){
      let value=`; ${document.cookie}`;
      let pars=value.split(`; ${name}=`);
      if(pars.length===2) return pars.pop().split(';').shift();
      
    }
     if(getCookie('6e1c1e0942289efc7f35b10478a46bca') && getCookie('94a08da1fecbb6e8b46990538c7b50b2') ){
     location.href='../Campus/home';
    }else{
       
    }
</script>
</head>
<body class="scrollbar-hidden">
  <main>
    <!-- signin-email start -->
    <section class="auth signin-email">
      <div class="page-title"></div>
  
      <div class="heading">
        <h2>Créez votre compte dès maintenant.</h2>
        <p>Veuillez remplir tous les champs avec des informations correctes pour continuer</p>
      </div>
      <div class="auth-form">
        <form action="#">
          <div class="d-flex flex-column gap-16">
             <div >
              <label for="nom">Nom de famille</label>
              <input type="text" id="nom" placeholder="Entrez votre nom de famille" class="input-field d-block">
              <strong id="no" style="color:red;font-weight: bold;"></strong>
            </div>
             <div >
              <label for="prenom">Prénom</label>
              <input type="text" id="prenom" placeholder="Entrez votre numéro de téléphone" class="input-field d-block">
              <strong id="pre" style="color:red;font-weight: bold;"></strong>
            </div>
            <div>
              <label for="université">Université :</label>
              <select id="université" class="input-field d-block">
               
                <option value="Université Nazi Boni">Université Nazi Boni</option>
              
              </select>
              <strong id="univ" style="color:red;font-weight: bold;"></strong>
            </div>
            
            <div >
              <label for="numero">Numéro de téléphone sans l'indicatif +226</label>
              <input type="number" id="numero" placeholder="Entrez votre numéro de téléphone" class="input-field d-block">
              <strong id="nu" style="color:red;font-weight: bold;"></strong>
            </div>
            <div>
              <label for="mdp">Mot de passe</label>
              <div class="position-relative">
                <input type="password" id="mdp" data-pssws-shown="false" placeholder="Entrez un mot de passe" class="input-psswd input-field d-block">
                <button type="button" class="eye-btn">
                  <span class="eye-off">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M19.1704 3.71413C19.4631 3.42862 19.9217 3.42862 20.2046 3.71413C20.4974 3.99964 20.4974 4.4722 20.2046 4.75771L18.4288 6.54952C19.8436 7.84907 21.0438 9.60149 21.9415 11.7083C22.0195 11.8954 22.0195 12.112 21.9415 12.2892C19.8534 17.1921 16.1358 20.1259 11.9987 20.1259H11.9889C10.1058 20.1259 8.30063 19.5056 6.71018 18.3735L4.81725 20.2834C4.67089 20.4311 4.4855 20.5 4.30011 20.5C4.11472 20.5 3.91957 20.4311 3.78297 20.2834C3.53903 20.0373 3.5 19.6435 3.69515 19.358L3.72442 19.3186L18.1556 4.75771C18.1751 4.73802 18.1946 4.71833 18.2044 4.69864C18.2239 4.67895 18.2434 4.65926 18.2532 4.63957L19.1704 3.71413Z" fill="#9CA4AB"/>
                    </svg>
                  </span>
                  <span class="eye-on d-none">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.963 4C14.0059 4 16.1859 4.87833 18.1468 6.75853C19.5958 8.148 20.8498 9.93413 21.9097 12.1101C22.0197 12.3345 22.0297 12.6077 21.9367 12.8411C20.9488 15.3345 19.6418 17.2407 18.0158 18.5441C15.9399 20.2067 13.7489 21 11.999 21C10.026 21 8.26503 20.405 6.25907 18.6268C4.68211 17.2305 3.29514 15.339 2.09516 12.9601C2.03656 12.8437 2.00401 12.7128 2.00035 12.5789C1.99669 12.4449 2.02203 12.312 2.07416 12.1917C2.80815 10.4997 3.92512 8.8484 5.42109 7.23113C7.43805 5.05173 9.833 4 11.963 4Z" fill="#9CA4AB"/>
                    </svg>
                  </span>
                </button>
              </div>
              <strong id="md" style="color:red;font-weight: bold;"></strong>
            </div>
            <div id="con">
              <label for="confmdp">Confirmation du mot de passe</label>
              <div class="position-relative">
                <input type="password" id="confmdp" data-pssws-shown="false" placeholder="Entrez le mot de passe que vous avez saisi précédemment" class="input-psswd input-field d-block">
                <button type="button" class="eye-btn">
                  <span class="eye-off">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M19.1704 3.71413C19.4631 3.42862 19.9217 3.42862 20.2046 3.71413C20.4974 3.99964 20.4974 4.4722 20.2046 4.75771L18.4288 6.54952C19.8436 7.84907 21.0438 9.60149 21.9415 11.7083C22.0195 11.8954 22.0195 12.112 21.9415 12.2892C19.8534 17.1921 16.1358 20.1259 11.9987 20.1259H11.9889C10.1058 20.1259 8.30063 19.5056 6.71018 18.3735L4.81725 20.2834C4.67089 20.4311 4.4855 20.5 4.30011 20.5C4.11472 20.5 3.91957 20.4311 3.78297 20.2834C3.53903 20.0373 3.5 19.6435 3.69515 19.358L3.72442 19.3186L18.1556 4.75771C18.1751 4.73802 18.1946 4.71833 18.2044 4.69864C18.2239 4.67895 18.2434 4.65926 18.2532 4.63957L19.1704 3.71413Z" fill="#9CA4AB"/>
                    </svg>
                  </span>
                  <span class="eye-on d-none">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.963 4C14.0059 4 16.1859 4.87833 18.1468 6.75853C19.5958 8.148 20.8498 9.93413 21.9097 12.1101C22.0197 12.3345 22.0297 12.6077 21.9367 12.8411C20.9488 15.3345 19.6418 17.2407 18.0158 18.5441C15.9399 20.2067 13.7489 21 11.999 21C10.026 21 8.26503 20.405 6.25907 18.6268C4.68211 17.2305 3.29514 15.339 2.09516 12.9601C2.03656 12.8437 2.00401 12.7128 2.00035 12.5789C1.99669 12.4449 2.02203 12.312 2.07416 12.1917C2.80815 10.4997 3.92512 8.8484 5.42109 7.23113C7.43805 5.05173 9.833 4 11.963 4Z" fill="#9CA4AB"/>
                    </svg>
                  </span>
                </button>
              </div>
            </div>
            <strong id="confmd" style="color:red;font-weight: bold;"></strong>
          </div>
          <!-- Le bouton déclenche le modal grâce aux attributs data-bs-toggle et data-bs-target -->
          <div id="bouton">
                    <a href="#" onclick="valide()" class="btn-primary">M'inscrire</a>
          </div>
          <div id="bouton1" style="display:none;">
                    <a  class="btn-primary">Vérification en cour..</a>
          </div>


  
        <h6>J'ai déjà un compte ? <a href="index">Connexion</a></h6>
      </div>
    </section>
    <!-- signin-email end -->
  </main>
  <center>
    <footer>
      &copy; 2025 JCDIGIT - Tous droits réservés
    </footer>
  </center>

 <!-- Bouton pour ouvrir le modal -->


<!-- Modal personnalisé (non Bootstrap) -->
<!-- Modal -->
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Inscription réussie ! Bienvenue sur SavoirsCampus 😊</h4>
    <img src="../logo/logo2.png" alt="Icône déverrouillée" style="color:green;" width="100" height="100">
    
  </div>
</div>


  <!-- Script AJAX et autres scripts -->
  <script type="text/javascript">
    // Vous pouvez conserver ou adapter cette fonction pour envoyer les données d'inscription au back-end
    function valide(){
      var université = document.getElementById('université').value;
      var nom = document.getElementById('nom').value;
      var mdp = document.getElementById('mdp').value;
      var confmdp = document.getElementById('confmdp').value;
      var numero = document.getElementById('numero').value;
      var prenom = document.getElementById('prenom').value;
      var xhr = new XMLHttpRequest();
      xhr.open("POST", '../server/inscription.php', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
          var error = xhr.responseText;
          //pour le champs nom
          console.log(error)
          if(error === "<center>Le nom ne peut pas être vide!" || error === "<center>Le nom doit contenir uniquement des lettres et des espaces, pas de chiffres ni de caractères spéciaux !</center>"|| error==="<center>Le nom entrez est invalide!"||error==="<center>Le nom est trop court!"||error==="<center>Le nom est trop court!"||error==="<center>Le nom est trop long!"){
            var nom = document.querySelector("#nom");
            var no = document.querySelector("#no");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
          }

          // pour le champs prénom
          if(error === "<center>Le prénom est obligatoire!" || error === "<center>Le prénom doit contenir que des lettres pas de chiffres et de caractère spéciaux!"|| error==="<center>Le prénom entrez est invalide!"||error==="<center>Le prénom est trop court!"||error==="<center>Le prénom est trop court!"||error==="<center>Le prénom est trop long!"){
            var nom = document.querySelector("#prenom");
            var no = document.querySelector("#pre");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';


          }
          // pour l'université
          if(error === "<center>Veuillez sélectionner votre université.!" || error === "<center>L'université sélectionner est invalide!"|| error==="<center>L'université entrez n'existe pas dans la base de donnée!"){
            var nom = document.querySelector("#université");
            var no = document.querySelector("#univ");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';


          } 
          // pour le numéro de téléphone
          if(error === "<center>Le numéro de téléphone est obligatoire!" || error === "<center>Votre numéro de téléphone doit contenir que des chiffres et non d'autre caractère"|| error==="<center>Le numéro de téléphone entrez est invalide!"||error==="<center>Ce numéro de téléphone est déja associé à un autre compte!"){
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

          if(error === "<center>La confirmation du mot de passe est obligatoire!"){
            var nom = document.querySelector("#confmdp");
            var no = document.querySelector("#confmd");
            nom.style.border = "2px solid red";
            no.innerHTML = error;
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';


          }

          if(error==="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
            setTimeout(()=>{
              location.href='information';
            },2000)
          }
        }
      }
      var data = 'université=' + encodeURIComponent(université) +
                 "&numero=" + encodeURIComponent(numero) +
                 "&mdp=" + encodeURIComponent(mdp) +
                 "&confmdp=" + encodeURIComponent(confmdp) +
                 "&nom=" + encodeURIComponent(nom) +
                 "&prenom=" + encodeURIComponent(prenom);
      xhr.send(data);
  
      function resetUni(){
        var nom = document.querySelector("#nom");
        var no = document.querySelector("#no");
        nom.style.border = "";
        no.innerHTML = "";
        document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';


      }
      setTimeout(resetUni, 4000);

      setTimeout(()=>{
        var nom = document.querySelector("#prenom");
        var no = document.querySelector("#pre");
        nom.style.border = "";
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },4000)

      setTimeout(()=>{
        var nom = document.querySelector("#université");
        var no = document.querySelector("#univ");
        nom.style.border = "";
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },4000)

      setTimeout(()=>{
        var nom = document.querySelector("#numero");
        var no = document.querySelector("#nu");
        nom.style.border = "";
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },4000)
      setTimeout(()=>{
        var nom = document.querySelector("#mdp");
        var no = document.querySelector("#md");
        nom.style.border = "";
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },3000)

      setTimeout(()=>{
        var nom = document.querySelector("#confmdp");
        var no = document.querySelector("#confmd");
        nom.style.border = "";
        no.innerHTML = "";
            document.getElementById('bouton').style.display='';
            document.getElementById('bouton1').style.display='none';


      },4000)
    }

   
  </script>
  

  <!-- jquery -->
  <script src="../assets/js/jquery-3.6.1.min.js"></script>
  <!-- bootstrap -->
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <!-- jquery ui -->
  <script src="../assets/js/jquery-ui.js"></script>
  <!-- mixitup -->
  <script src="../assets/js/mixitup.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.3/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.3/Draggable.min.js"></script>
  <!-- swiper -->
  <script src="../assets/js/swiper-bundle.min.js"></script>
  <!-- datepicker -->
  <script src="../assets/js/jquery.datetimepicker.full.js"></script>
  <!-- script -->
  <script src="../assets/js/script.js"></script>
</body>
</html>

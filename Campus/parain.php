<?php 
require('../server/index.php');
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

  <!-- welcome -->
  <link rel="stylesheet" href="../assets/css/welcome.css">

  <!-- auth -->
  <link rel="stylesheet" href="../assets/css/auth.css">
  <script>
 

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
  <main>
    <!-- signin-email start -->
    <section class="auth signin-email">
      <div class="page-title text-center"></div>
      <br><br>
      <div class="auth-form">
        <form action="#">
          <div class="d-flex flex-column gap-16">
            <strong id="err" style="color:red;font-weight: bold;"></strong>
            <div>
              <h6>Comment avez attendu parlez de nous si ces par l'intermédiaire d'un amis entrez sont nom et som prénom ainsi que sont numéro de téléphone si c'est a l'aide d'une de nos affiche publicitaire veuillez ignoré cette partie</h6><br>
              <label for="numero">Numéro de téléphone</label>
              <input type="number" id="numero" placeholder="Entrez un numéro de téléphone" class="input-field d-block">
               <strong id="nu" style="color:red;font-weight: bold;"></strong>
            </div>
            <div style="display:none;">
              
              <input  value="<?= $res['id_unique'] ?>" id="id_unique"  class="input-field d-block">
               <strong id="no" style="color:red;font-weight: bold;"></strong>
            </div>
            
          </div>
          <!-- Le bouton déclenche le modal grâce à data-bs-toggle -->
           <div id="bouton">
                    <a href="#" onclick="valide()" class="btn-primary">Validé</a>
          </div>
          <div id="bouton1" style="display:none;">
                    <a  class="btn-primary">Vérification en cour..</a>
          </div>
        </form>
  
        
      </div>
    </section>
    <!-- signin-email end -->
  </main>
  <center>
    <footer>
      &copy; 2025 Soufi-ragui - Tous droits réservés
    </footer>
  </center>

  


<!-- Modal personnalisé (non Bootstrap) -->
<!-- Modal -->
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Merçi pour votre coopération 😉</h4>
    <img src="../logo/logo2.png" alt="Icône déverrouillée" style="color:green;" width="100" height="100">
    
  </div>
</div>

  <!-- jquery -->
  <script type="text/javascript">
     function valide(){
     
      var id_unique = document.getElementById('id_unique').value;
      var numero = document.getElementById('numero').value;
      var xhr = new XMLHttpRequest();
      xhr.open("POST", '../server/parainage.php', true);
      xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
      xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
          var error = xhr.responseText;
           console.log(error)
          // pour le numéro de téléphone
           if(error === "<center>Le numéro de téléphone est obligatoire!" || error === "<center>Votre numéro de téléphone doit contenir que des chiffres et non d'autre caractère"|| error==="<center>Le numéro de téléphone entrez est invalide!"||error==="<center>Ce numéro de téléphone est déja associé à un autre compte!"){
            var nom = document.querySelector("#numero");
            var no = document.querySelector("#nu");
            nom.style.border = "2px solid red";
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
              location.href='home';
            },3000)
          }
        }
      }
      var data = 'numero=' + encodeURIComponent(numero) +
                 "&id_unique=" + encodeURIComponent(id_unique);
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

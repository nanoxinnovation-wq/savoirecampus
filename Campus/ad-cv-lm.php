<?php 
require('../server/index.php');
if($res['abonement'] !=null){
}else{
  header('location:home');
  exit;
}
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

  <!-- date-time-picker -->
  <link rel="stylesheet" href="assets/css/datetimepicker.css">

  <!-- common -->
  <link rel="stylesheet" href="assets/css/common.css">

  <!-- animations -->
  <link rel="stylesheet" href="assets/css/animations.css">

  <!-- welcome -->
  <link rel="stylesheet" href="assets/css/welcome.css">

  <!-- profile -->
  <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body class="scrollbar-hidden">
 

  <main>
    <!-- page-title -->
    <div class="page-title">
      <a href="home">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
        <img src="assets/svg/arrow-left-black.svg" alt="arrow">
      </button>
      </a>
      <h3 class="main-title">Rédaction de CV et Lettre de motivation</h3>
    </div>
 <?php 
$cours=$db->prepare('SELECT * FROM cv_et_lm');
$cours->execute();
$cours=$cours->fetch();
if($cours['id_unique']==$_SESSION['id_unique'] && $cours['validation'] ==0){
   echo "<br><br><br><br><br><br>
   <div style='text-align: center;'>
   <img src='../logo/12.jpg' ><br>
     <h4><strong>Vous avez une demande de rédaction ou de lettre de motivation qui est en cour.Veuillez attendre la fin Merci😉</strong></h4>
     <br>
     
   </div>";
}else{?>
    <!-- add-address start -->
    <section class="add-address p-24 pt-0">
     
      <form action="#">
<div class="mb-24">
  <label for="depart">Type de document</label>
  <select  class="input-field" id="type" >
    <option value="">Choisir le type de document a redigé</option>
    <option value="CV">CV</option>
    <option value="Lettre de motivation">Lettre de motivation</option>
  </select>
  <strong id="ty" style="color:red;font-weight: bold;">
    
  </strong>
</div>

<div class="mb-24">
  <label for="depart">Poste ( A laisser vide si le type de document est un CV )</label>
  <input type="text"  class="input-field" id="poste" placeholder="Entrez le nom du poste">
</div>

<div class="mb-24">
  <label for="depart">Nom de l'entreprise ou de la structure ( A laisser vide si le type de document est un CV )</label>
  <input type="text"  class="input-field" id="entreprise" placeholder="Entrez le nom l'entreprise ou de la struture">
</div>

<div class="mb-24">
  <label for="condition">Parcours scolaire et universitaire</label>
  <textarea id="cursuce_scolaire" cols="6" class="input-field" placeholder="Décrivez nous votre parcours scolaire et universitaire"></textarea>
  <strong id="cu" style="color:red;font-weight: bold;"></strong>
</div>

<div class="mb-24">
  <label for="condition">Parcours professionnel</label>
  <textarea id="experience" cols="6" class="input-field" placeholder="Décrivez nous votre parcours scolaire et universitaire et votre expérience"></textarea>
  <strong id="ex" style="color:red;font-weight: bold;"></strong>
</div>

        <div class="pay-btn mt-64" id="bouton">
        <button type="button" onclick="valide()" class="btn-primary" data-bs-toggle="modal" data-bs-target="#orderSuccessModal">Validez</button>
      </div>

      <div id="bouton1" style="display:none;">
                    <a  class="btn-primary">Vérification en cour..</a>
          </div>
      </form>
    
    </section>
    <!-- add-address end -->
  </main>
  <center>
    <footer>
      &copy; 2025 JCDIGIT - Tous droits réservés
    </footer>
  </center>
<?php } ?>
 <!-- Bouton pour ouvrir le modal -->
<!-- Modal personnalisé (non Bootstrap) -->
<!-- Modal -->
<div id="inscriptionModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); z-index: 9999;">
  <div style="background-color: white; width: 90%; max-width: 500px; margin: auto; padding: 20px; border-radius: 8px; text-align: center; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
    
    <button id="closeModalBtn" style="position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px;">&times;</button>

    <h4>Publication réussie ! 😊 Merci. Vous recevrez une notification une fois le document terminée.</h4>
<img src="../logo/logo2.png" alt="Icône de confirmation" width="100" height="100">
    
  </div>
</div>

<script type="text/javascript">
  
  function valide(){
    var type=document.getElementById('type').value
    var poste=document.getElementById('poste').value
    var entreprise=document.getElementById('entreprise').value
    var cursuce_scolaire=document.getElementById('cursuce_scolaire').value
    var experience=document.getElementById('experience').value
    const formData= new FormData();
    formData.append("type",type);
    formData.append("poste",poste);
    formData.append("entreprise",entreprise);
    formData.append("cursuce_scolaire",cursuce_scolaire);
    formData.append("experience",experience);
    var xhr= new XMLHttpRequest();
    xhr.open('POST','../server/ad-cv',true);
    xhr.onreadystatechange=function(){
      if(xhr.readyState==4 && xhr.status==200){
        var error=xhr.responseText.trim()
console.log(error)
            if(error=="<center>Ce champ ne doit pas être vide.</center>"){
              document.getElementById('type').style.borderColor='red';
              document.getElementById('ty').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez indiquer votre parcoure scolaire et universitaire.</center>"){
              document.getElementById('cursuce_scolaire').style.borderColor='red';
              document.getElementById('cu').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

             if(error=="<center>Veuillez indiquer vos experience personnelle.</center>"){
              document.getElementById('experience').style.borderColor='red';
              document.getElementById('ex').innerHTML=error;
              document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='';
            }

            

        if(error=="ok"){
            document.getElementById('inscriptionModal').style.display='block';
            document.getElementById('bouton').style.display='none';
            document.getElementById('bouton1').style.display='none';
            setTimeout(()=>{
              location.href='home';
            },3000)    
        }
      }
    }
    xhr.send(formData);
    setTimeout(function(){
         document.getElementById('type').style.borderColor='';
     document.getElementById('ty').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('cursuce_scolaire').style.borderColor='';
     document.getElementById('cu').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

    setTimeout(function(){
         document.getElementById('experience').style.borderColor='';
     document.getElementById('ex').innerHTML='';
     document.getElementById('bouton').style.display='';
        document.getElementById('bouton1').style.display='none';
    },3000)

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
  <!-- swiper -->
  <script src="assets/js/swiper-bundle.min.js"></script>
  <!-- datepicker -->
  <script src="assets/js/jquery.datetimepicker.full.js"></script>
  <!-- script -->
  <script src="assets/js/script.js"></script>
</body>
</html>
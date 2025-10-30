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
  
  <!-- Style pour les notifications popup -->
  <style>
    .notification-popup {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 16px 24px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      z-index: 9999;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 14px;
      font-weight: 500;
      animation: slideInRight 0.3s ease-out;
      max-width: 400px;
      min-width: 300px;
    }
    
    .notification-popup.success {
      background-color: #10b981;
      color: white;
    }
    
    .notification-popup.error {
      background-color: #ef4444;
      color: white;
    }
    
    .notification-popup.hide {
      animation: slideOutRight 0.3s ease-in forwards;
    }
    
    .notification-icon {
      flex-shrink: 0;
    }
    
    @keyframes slideInRight {
      from {
        transform: translateX(400px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
    
    @keyframes slideOutRight {
      from {
        transform: translateX(0);
        opacity: 1;
      }
      to {
        transform: translateX(400px);
        opacity: 0;
      }
    }
  </style>
  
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
  

  <main class="profile-main">
    <!-- page-title -->
    <div class="page-title">
      <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
      
      </button>
      <h3 class="main-title">Changer le mot de passe</h3>
    </div>
<br><br>
    <!-- change-password start -->
    <section class="change-password px-24">
      <h4 class="mb-24">Le nouveau mot de passe doit être différent du mot de passe actuel</h4>
      <div class="mb-16">
        <label for="cpass">Mot de passe</label>
        <div class="position-relative">
          <input type="password" id="cpass" data-pssws-shown="false" placeholder="Entrez votre mot de passe" class="input-psswd input-field d-block">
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
      </div>
      <ul class="mb-16">
        <li class="d-flex gap-04" id="length-check">
          <img src="assets/svg/check-green-outline.svg" alt="icon">
          <p>Il doit y avoir au moins 8 caractères</p>
        </li>
        <li class="d-flex gap-04" id="special-check">
          <img src="assets/svg/check-green-outline.svg" alt="icon">
          <p>Il doit y avoir un caractère spécial comme @!#</p>
        </li>
      </ul>
      <div>
        <label for="ccpass">Confirmer le mot de passe</label>
        <div class="position-relative">
          <input type="password" id="ccpass" data-pssws-shown="false" placeholder="Confirmez votre mot de passe" class="input-psswd input-field d-block">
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
      </div>
    </section>
    <!-- change-password end -->

    <!-- submit-btn start -->
    <div class="submit-btn px-24 pt-24 pb-36 bottom-btn">
      <button type="button" class="btn-primary" id="submitBtn">Soumettre</button>
    </div>
    <!-- submit-btn end -->
  </main>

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

  <script src="../online.js"></script>
  
  <!-- script -->
  <script src="assets/js/script.js"></script>

  <!-- Change Password Script -->
  <script>
  // Fonction pour obtenir les cookies
function getCookie(name){
  let value= `; ${document.cookie}`;
  let pars=value.split(`; ${name}=`);
  if(pars.length ===2) return pars.pop().split(';').shift();
}

// Fonction pour afficher une notification popup
function showNotification(message, type) {
  // Supprimer les anciennes notifications
  const oldNotif = document.querySelector('.notification-popup');
  if(oldNotif) {
    oldNotif.remove();
  }
  
  // Créer la nouvelle notification
  const notification = document.createElement('div');
  notification.className = 'notification-popup ' + type;
  
  let iconSvg = '';
  if(type === 'success') {
    iconSvg = '<svg class="notification-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" fill="white"/></svg>';
  } else {
    iconSvg = '<svg class="notification-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="white"/></svg>';
  }
  
  notification.innerHTML = iconSvg + '<span>' + message + '</span>';
  
  document.body.appendChild(notification);
  
  // Supprimer après 3 secondes
  setTimeout(function() {
    notification.classList.add('hide');
    setTimeout(function() {
      notification.remove();
    }, 300);
  }, 3000);
}

// Validation du mot de passe en temps réel
document.getElementById('cpass').addEventListener('input', function() {
  const password = this.value;
  const lengthCheck = document.getElementById('length-check');
  const specialCheck = document.getElementById('special-check');
  
  // Vérifier la longueur (au moins 8 caractères)
  if(password.length >= 8) {
    lengthCheck.style.opacity = '1';
  } else {
    lengthCheck.style.opacity = '0.5';
  }
  
  // Vérifier les caractères spéciaux
  const specialChars = /[@!#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;
  if(specialChars.test(password)) {
    specialCheck.style.opacity = '1';
  } else {
    specialCheck.style.opacity = '0.5';
  }
});

// Soumission du formulaire
document.getElementById('submitBtn').addEventListener('click', function() {
  const password = document.getElementById('cpass').value;
  const confirmPassword = document.getElementById('ccpass').value;
  
  // DEBUG: Afficher les valeurs
  console.log('Password:', password);
  console.log('Confirm Password:', confirmPassword);
  
  // Validation côté client
  if(password.length < 8) {
    showNotification('Le mot de passe doit contenir au moins 8 caractères', 'error');
    return;
  }
  
  const specialChars = /[@!#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;
  if(!specialChars.test(password)) {
    showNotification('Le mot de passe doit contenir au moins un caractère spécial (@!#$%^&*...)', 'error');
    return;
  }
  
  if(password !== confirmPassword) {
    showNotification('Les mots de passe ne correspondent pas', 'error');
    return;
  }
  
  // Récupérer les cookies d'authentification
  const id_unique = getCookie('6e1c1e0942289efc7f35b10478a46bca');
  const token = getCookie('94a08da1fecbb6e8b46990538c7b50b2');
  
  // DEBUG: Afficher les cookies
  console.log('ID Unique:', id_unique);
  console.log('Token:', token);
  console.log('All Cookies:', document.cookie);
  
  if(!id_unique || !token) {
    showNotification('Session expirée. Veuillez vous reconnecter.', 'error');
    setTimeout(function() {
      location.href = '../auth/index';
    }, 3000);
    return;
  }
  
  // Désactiver le bouton pendant la requête
  const btn = this;
  btn.disabled = true;
  btn.textContent = 'Chargement...';
  
  // Créer la requête XMLHttpRequest
  const xhr = new XMLHttpRequest();
  
  // CORRECTION: Gestion des erreurs réseau
  xhr.onerror = function() {
    btn.disabled = false;
    btn.textContent = 'Soumettre';
    showNotification('Erreur réseau. Vérifiez votre connexion internet.', 'error');
    console.error('Erreur réseau XHR');
  };
  
  xhr.ontimeout = function() {
    btn.disabled = false;
    btn.textContent = 'Soumettre';
    showNotification('La requête a expiré. Réessayez.', 'error');
    console.error('Timeout XHR');
  };
  
  // Définir un timeout de 30 secondes
  xhr.timeout = 30000;
  
  xhr.onreadystatechange = function() {
    console.log('ReadyState:', xhr.readyState, 'Status:', xhr.status);
    
    if(xhr.readyState === 4) {
      btn.disabled = false;
      btn.textContent = 'Soumettre';
      
      console.log('Response Text:', xhr.responseText);
      console.log('Status:', xhr.status);
      
      if(xhr.status === 200) {
        try {
          // Vérifier si la réponse est bien du JSON
          if(xhr.responseText.trim() === '') {
            showNotification('Réponse vide du serveur', 'error');
            return;
          }
          
          const response = JSON.parse(xhr.responseText);
          console.log('Response parsed:', response);
          
          if(response.success) {
            showNotification(response.message, 'success');
            // Vider les champs
            document.getElementById('cpass').value = '';
            document.getElementById('ccpass').value = '';
            // Rediriger vers la page de profil après 3 secondes
            setTimeout(function() {
              location.href = 'paramètre';
            }, 3000);
          } else {
            showNotification(response.message, 'error');
          }
        } catch(e) {
          console.error('Erreur parsing JSON:', e);
          console.error('Response reçue:', xhr.responseText);
          showNotification('Erreur lors du traitement de la réponse: ' + e.message, 'error');
        }
      } else if(xhr.status === 0) {
        // Status 0 signifie généralement un problème CORS ou que la requête n'a pas abouti
        showNotification('Impossible de contacter le serveur. Vérifiez le chemin du fichier change.php', 'error');
      } else {
        showNotification('Erreur serveur (Code: ' + xhr.status + ')', 'error');
        console.error('Response:', xhr.responseText);
      }
    }
  };
  
  // Ouvrir la connexion
  xhr.open('POST', 'change.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  
  // DEBUG: Log avant l'envoi
  console.log('Envoi de la requête vers: change.php');
  
  // Envoyer les données
  var data = 'password=' + encodeURIComponent(password) + 
               '&confirm_password=' + encodeURIComponent(confirmPassword);
  
  console.log('Data envoyée:', data);
  
  xhr.send(data);
});
  </script>
</body>
</html>
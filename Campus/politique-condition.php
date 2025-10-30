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

  <!-- CSS de base -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
  <link rel="stylesheet" href="assets/css/jquery.datetimepicker.css">
  <link rel="stylesheet" href="assets/css/jquery-ui.min.css">
  <link rel="stylesheet" href="assets/css/datetimepicker.css">
  <link rel="stylesheet" href="assets/css/common.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/welcome.css">
  <link rel="stylesheet" href="assets/css/profile.css">

  <!-- CSS personnalisé -->
  <style>
    .faq h4 {
      font-size: 20px;
      margin-top: 24px;
      color: #222;
    }

    .faq p, .faq ul {
      font-size: 16px;
      line-height: 1.6;
      color: #333;
    }

    .faq ul {
      padding-left: 20px;
    }

    .faq ul li {
      margin-bottom: 8px;
    }

    .faq .toggle-section {
      cursor: pointer;
      background: #f0f0f0;
      padding: 12px 16px;
      border-radius: 8px;
      margin-top: 16px;
      transition: background 0.3s ease;
      font-weight: bold;
    }

    .faq .toggle-section:hover {
      background: #e0e0e0;
    }

    .faq .content-section {
      display: none;
      margin-top: 8px;
      padding: 12px;
      background: #fafafa;
      border-left: 4px solid #007bff;
      border-radius: 4px;
    }

    .faq .active + .content-section {
      display: block;
    }
  </style>

  <script type="text/javascript">
    function getCookie(name){
      let value = `; ${document.cookie}`;
      let pars = value.split(`; ${name}=`);
      if(pars.length === 2) return pars.pop().split(';').shift();
    }

    if(!(getCookie('6e1c1e0942289efc7f35b10478a46bca') && getCookie('94a08da1fecbb6e8b46990538c7b50b2'))){
      location.href='../auth/index'; 
    }
  </script>
</head>
<body class="scrollbar-hidden">
  <main>
    <div class="page-title">
      <a href="paramètre">
        <button type="button" class="back-btn back-page-btn d-flex align-items-center justify-content-center rounded-full">
          <img src="assets/svg/arrow-left-black.svg" alt="arrow">
        </button>
      </a>
      <h3 class="main-title">Politique et Confidentialité & CGU</h3>
    </div>

    <section class="faq px-24 py-32">
      <div class="accordion-body">
        <div class="toggle-section">Politique et Confidentialité de SavoireCampus</div>
        <div class="content-section">
          <p><strong>Dernière mise à jour :</strong> 29 avril 2025</p>
          <p>Bienvenue sur SavoireCampus. Votre confiance est essentielle pour nous. Cette Politique de Confidentialité explique comment nous collectons, utilisons et protégeons vos données personnelles lorsque vous utilisez notre plateforme.</p>

          <p><strong>1. Collecte des données :</strong></p>
          <ul>
            <li>Nom et prénom</li>
            <li>Adresse e-mail</li>
            <li>Numéro de téléphone (facultatif)</li>
            <li>Informations de paiement (exclusivement pour l'abonnement)</li>
            <li>Historique d'utilisation (cours consultés, téléchargements effectués)</li>
          </ul>

          <p><strong>2. Utilisation des données :</strong></p>
          <ul>
            <li>Vous fournir l'accès aux contenus éducatifs</li>
            <li>Gérer votre abonnement annuel</li>
            <li>Améliorer la qualité de nos services</li>
            <li>Communiquer avec vous (notifications, mises à jour)</li>
          </ul>

          <p><strong>3. Partage des données :</strong></p>
          <ul>
            <li>Obligation légale</li>
            <li>Partenaires strictement nécessaires pour la gestion du service (ex. prestataires de paiement)</li>
          </ul>

          <p><strong>4. Sécurité des données :</strong><br>
          Mesures techniques et organisationnelles mises en place pour protéger vos données contre l'accès non autorisé, la perte ou le vol.</p>

          <p><strong>5. Durée de conservation :</strong><br>
          Vos données sont conservées pendant la durée de votre abonnement actif, et jusqu'à 2 ans après sa résiliation, sauf demande expresse de suppression.</p>

          <p><strong>6. Vos droits :</strong></p>
          <ul>
            <li>Accéder à vos données personnelles</li>
            <li>Demander leur rectification ou suppression</li>
            <li>Retirer votre consentement</li>
            <li>Nous contacter à : jcdigits@gmail.com</li>
          </ul>
        </div>

        <div class="toggle-section">Conditions Générales d'Utilisation de SavoireCampus</div>
        <div class="content-section">
          <p><strong>Dernière mise à jour :</strong> 29 avril 2025</p>
          <p>En utilisant SavoireCampus, vous acceptez les présentes Conditions Générales d'Utilisation (CGU).</p>

          <p><strong>1. Objet :</strong><br>
          Plateforme d'accès aux cours, TD, TP et anciens devoirs, proposée à tout étudiant pour un abonnement annuel de 1000 FCFA.</p>

          <p><strong>2. Accès et abonnement :</strong></p>
          <ul>
            <li>Réservé aux utilisateurs ayant payé l'abonnement annuel</li>
            <li>Accès illimité durant la période de validité</li>
            <li>Aucun remboursement après paiement</li>
          </ul>

          <p><strong>3. Utilisation du service :</strong></p>
          <ul>
            <li>Usage personnel et éducatif uniquement</li>
            <li>Interdiction de partager, revendre ou redistribuer</li>
            <li>Ne pas perturber ou endommager le site ou ses contenus</li>
          </ul>

          <p><strong>4. Propriété intellectuelle :</strong><br>
          Tous les contenus sont protégés par le droit d’auteur. Reproduction interdite sans autorisation écrite.</p>

          <p><strong>5. Responsabilités :</strong><br>
          SavoireCampus fait tout son possible pour fournir des contenus exacts, mais ne peut garantir l'absence d'erreurs.</p>

          <p><strong>6. Résiliation :</strong><br>
          En cas de non-respect des CGU, votre accès peut être suspendu ou résilié sans remboursement.</p>

          <p><strong>7. Modifications des CGU :</strong><br>
          Elles peuvent être modifiées à tout moment. Vous serez notifié en cas de changement important.</p>

          <p><strong>8. Contact :</strong><br>
          Pour toute question, écrivez à : jcdigits@gmail.com</p>
        </div>
      </div>
    </section>
  </main>

  <!-- JS de base -->
  <script src="assets/js/jquery-3.6.1.min.js"></script>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/jquery-ui.js"></script>
  <script src="assets/js/mixitup.min.js"></script>
  <script src="../online.js"></script>
  <script src="assets/js/swiper-bundle.min.js"></script>
  <script src="assets/js/jquery.datetimepicker.full.js"></script>
  <script src="assets/js/script.js"></script>

  <!-- JS personnalisé -->
  <script>
    document.querySelectorAll('.toggle-section').forEach(button => {
      button.addEventListener('click', () => {
        button.classList.toggle('active');
        const content = button.nextElementSibling;
        content.style.display = content.style.display === 'block' ? 'none' : 'block';
      });
    });
  </script>
</body>
</html>

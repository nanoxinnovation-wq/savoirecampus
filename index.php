<?php 
require("server/db.php");

  ?>

  <!DOCTYPE html>
  <html>
  <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <title></title>
     <script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('service-worker.js')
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
    navigator.serviceWorker.register('service-worker.js')
      .then(reg => console.log('SW enregistré', reg))
      .catch(err => console.error('SW échec', err));
  });
}

  
  navigator.serviceWorker.addEventListener('message', async (event) => {
  if (event.data && event.data.type === 'persist') {
    if (navigator.storage && navigator.storage.persist) {
      const isPersisted = await navigator.storage.persist();
      console.log(isPersisted
        ? "✅ Le cache est persistant."
        : "⚠️ Le cache pourrait être effacé automatiquement.");
    }
  }
});
</script>
  </head>
  <body>
  
  </body>
  <script type="text/javascript">
     function getCookie(name){
      let value=`; ${document.cookie}`;
      let pars=value.split(`; ${name}=`);
      if(pars.length === 2) return pars.pop().split(';').shift();
     }
     if(getCookie('6e1c1e0942289efc7f35b10478a46bca') && getCookie('94a08da1fecbb6e8b46990538c7b50b2') ){
      location.href='Campus/home';
     }else{
      location.href='auth/index';
     }
  </script>
  </html>

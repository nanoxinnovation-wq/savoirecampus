// ⚡ Polling pour vérifier la connexion toutes les 5 secondes
setInterval(checkConnection, 5000);

// Crée une petite div pour afficher les messages
const statusDiv = document.createElement('div');
statusDiv.style.position = 'fixed';
statusDiv.style.bottom = '-100px'; // 👈 Commence caché en bas
statusDiv.style.left = '50%';
statusDiv.style.transform = 'translateX(-50%)';
statusDiv.style.padding = '10px 20px';
statusDiv.style.borderRadius = '20px';
statusDiv.style.fontSize = '14px';
statusDiv.style.fontWeight = '500';
statusDiv.style.color = '#fff';
statusDiv.style.zIndex = '9999';
statusDiv.style.display = 'flex'; // 👈 pour aligner icône + texte
statusDiv.style.alignItems = 'center';
statusDiv.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.2)';
statusDiv.style.transition = 'bottom 0.5s ease, opacity 0.5s ease'; // 👈 animation douce
statusDiv.style.opacity = '0';
document.body.appendChild(statusDiv);

// Ajoute une icône
const icon = document.createElement('span');
icon.style.marginRight = '10px';
icon.style.fontSize = '18px';
icon.textContent = '📶'; // Icône par défaut (connexion OK)
statusDiv.appendChild(icon);

// Ajoute un span pour le texte
const textSpan = document.createElement('span');
statusDiv.appendChild(textSpan);

let isOnline = true; // état initial

async function checkConnection() {
  try {
    const response = await fetch('../ping.php?_=' + new Date().getTime(), { cache: "no-store" });
    if (response.ok) {
      if (!isOnline) {
        showStatus('Connexion rétablie', '#43a047', '📶'); // wifi ok
        isOnline = true;
      }
    } else {
      if (isOnline) {
        showStatus('Connexion perdue', '#e53935', '📴'); // wifi coupé
        isOnline = false;
      }
    }
  } catch (e) {
    if (isOnline) {
      showStatus('Connexion perdue', '#e53935', '📴');
      isOnline = false;
    }
  }
}

// Fonction pour afficher la notification
function showStatus(message, color, emoji) {
  textSpan.textContent = message;
  icon.textContent = emoji;
  statusDiv.style.backgroundColor = color;
  statusDiv.style.opacity = '1';
  statusDiv.style.bottom = '20px'; // 👈 slide vers le haut (visible)

  setTimeout(() => {
    statusDiv.style.opacity = '0';
    statusDiv.style.bottom = '-100px'; // 👈 slide vers le bas (invisible)
  }, 3000); // reste affiché 3 secondes
}

<?php 

require("../server/index.php");
if($res['role'] != 1){
  header('location:paramètre');
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #3b82f6;
            --secondary-color: #1e40af;
            --accent-color: #06b6d4;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-bg: #0f172a;
            --dark-surface: #1e293b;
            --dark-border: #334155;
            --light-bg: #ffffff;
            --light-surface: #f8fafc;
            --light-border: #e2e8f0;
            --text-light: #1f2937;
            --text-dark: #f1f5f9;
            --shadow-light: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-dark: 0 10px 25px rgba(0,0,0,0.3);
        }

        [data-theme="light"] {
            --bg-color: var(--light-bg);
            --surface-color: var(--light-surface);
            --border-color: var(--light-border);
            --text-color: var(--text-light);
            --shadow: var(--shadow-light);
        }

        [data-theme="dark"] {
            --bg-color: var(--dark-bg);
            --surface-color: var(--dark-surface);
            --border-color: var(--dark-border);
            --text-color: var(--text-dark);
            --shadow: var(--shadow-dark);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(6, 182, 212, 0.1) 0%, transparent 50%);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: var(--surface-color);
            padding: 1.5rem 2rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: slideInLeft 0.8s ease;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .theme-toggle {
            background: var(--primary-color);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
        }

        .theme-toggle:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }

        .theme-toggle::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transition: all 0.6s ease;
            transform: translate(-50%, -50%);
        }

        .theme-toggle:active::before {
            width: 120%;
            height: 120%;
        }

        .search-container {
            background: var(--surface-color);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            animation: slideInUp 0.8s ease 0.2s both;
        }

        .search-box {
            position: relative;
            max-width: 400px;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid var(--border-color);
            border-radius: 15px;
            background: var(--bg-color);
            color: var(--text-color);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .user-card {
            background: var(--surface-color);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInScale 0.6s ease forwards;
            opacity: 0;
            transform: scale(0.9);
        }

        .user-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .user-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
            transition: left 0.8s ease;
        }

        .user-card:hover::before {
            left: 100%;
        }

        .user-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            animation: pulse 2s infinite;
        }

        .user-info h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .user-info p {
            color: var(--text-color);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .user-details {
            display: grid;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .detail-label {
            font-weight: 500;
            color: var(--text-color);
            opacity: 0.8;
        }

        .detail-value {
            font-weight: 600;
            color: var(--primary-color);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            animation: fadeIn 0.5s ease;
        }

        .status-active {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .status-inactive {
            background: var(--border-color);
            color: var(--text-color);
        }

        .activate-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .activate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }

        .activate-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transition: all 0.6s ease;
            transform: translate(-50%, -50%);
        }

        .activate-btn:active::before {
            width: 300px;
            height: 300px;
        }

        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid var(--border-color);
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .no-results {
            text-align: center;
            padding: 3rem;
            color: var(--text-color);
            opacity: 0.6;
            font-size: 1.1rem;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            animation: slideInUp 0.8s ease 0.4s both;
        }

        .stat-card {
            background: var(--surface-color);
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-color);
            opacity: 0.7;
            font-weight: 500;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @media (max-width: 768px) {
            .container { padding: 1rem; }
            .header { flex-direction: column; gap: 1rem; }
            .users-grid { grid-template-columns: 1fr; }
            .stats-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body data-theme="light">
    <div class="container">
        <header class="header">
            <h1>🚀Savoire Campus</h1>
            <div class="header-actions">
                <button class="theme-toggle" onclick="toggleTheme()">
                    <span id="theme-icon">🌙</span>
                </button>
            </div>
        </header>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number" id="total-users">0</div>
                <div class="stat-label">Utilisateurs Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="active-subscriptions">0</div>
                <div class="stat-label">Abonnements Actifs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="expired-subscriptions">0</div>
                <div class="stat-label">Abonnements Expirés</div>
            </div>
        </div>

        <div class="search-container">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input 
                    type="text" 
                    class="search-input" 
                    placeholder="Rechercher un utilisateur..." 
                    id="searchInput"
                    onkeyup="searchUsers()"
                >
            </div>
        </div>

        <div id="loading" class="loading" style="display: none;">
            <div class="spinner"></div>
        </div>

        <div class="users-grid" id="usersContainer">
        </div>

        <div id="no-results" class="no-results" style="display: none;">
            <p>Aucun utilisateur trouvé 😔</p>
        </div>
    </div>

    <script>
        let allUsers = [];
        let currentTheme = localStorage.getItem('theme') || 'light';

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            setTheme(currentTheme);
            loadUsers();
        });

        // Gestion du thème
        function toggleTheme() {
            currentTheme = currentTheme === 'light' ? 'dark' : 'light';
            setTheme(currentTheme);
            localStorage.setItem('theme', currentTheme);
        }

        function setTheme(theme) {
            document.body.setAttribute('data-theme', theme);
            document.getElementById('theme-icon').textContent = theme === 'light' ? '🌙' : '☀️';
        }

        // Chargement des utilisateurs
        function loadUsers() {
            showLoading(true);
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../server/get_users.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    showLoading(false);
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                allUsers = response.users;
                                displayUsers(allUsers);
                                updateStats();
                            } else {
                                console.error('Erreur:', response.message);
                                showNoResults();
                            }
                        } catch (e) {
                            console.error('Erreur parsing JSON:', e);
                            showNoResults();
                        }
                    } else {
                        console.error('Erreur HTTP:', xhr.status);
                        showNoResults();
                    }
                }
            };
            
            xhr.send('action=get_users');
        }

        // Recherche d'utilisateurs
        function searchUsers() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            
            if (searchTerm === '') {
                displayUsers(allUsers);
                return;
            }

            showLoading(true);
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../server/search.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    showLoading(false);
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                displayUsers(response.users);
                            } else {
                                showNoResults();
                            }
                        } catch (e) {
                            console.error('Erreur parsing JSON:', e);
                            showNoResults();
                        }
                    }
                }
            };
            
            xhr.send('action=search&term=' + encodeURIComponent(searchTerm));
        }

        // Affichage des utilisateurs
        function displayUsers(users) {
            const container = document.getElementById('usersContainer');
            const noResults = document.getElementById('no-results');
            
            if (users.length === 0) {
                container.innerHTML = '';
                noResults.style.display = 'block';
                return;
            }
            
            noResults.style.display = 'none';
            container.innerHTML = '';
            
            users.forEach((user, index) => {
                const userCard = createUserCard(user);
                userCard.style.animationDelay = (index * 0.1) + 's';
                container.appendChild(userCard);
            });
        }

        // Création d'une carte utilisateur
        function createUserCard(user) {
            const card = document.createElement('div');
            card.className = 'user-card';
            
            const hasSubscription = user.abonement && user.abonement !== null;
            const isExpired = hasSubscription ? isSubscriptionExpired(user.abonement) : true;
            const daysRemaining = hasSubscription ? getDaysRemaining(user.abonement) : 0;
            
            const initials = (user.nom?.charAt(0) || '') + (user.prenom?.charAt(0) || '');
            
            card.innerHTML = `
                <div class="user-header">
                    <div class="user-avatar">${initials}</div>
                    <div class="user-info">
                        <h3>${user.nom || 'N/A'} ${user.prenom || 'N/A'}</h3>
                        <p>ID: ${user.id_unique || user.id}</p>
                    </div>
                </div>
                
                <div class="user-details">
                    <div class="detail-row">
                        <span class="detail-label">Téléphone</span>
                        <span class="detail-value">${user.numero || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date d'ajout</span>
                        <span class="detail-value">${formatDate(user.date_ins)}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Dernière MAJ</span>
                        <span class="detail-value">${formatDate(user.date_up)}</span>
                    </div>
                </div>
                
                <div style="text-align: center;">
                    ${hasSubscription && !isExpired ? `
                        <div class="status-badge status-active">
                            ✅ Abonnement Valide
                            <br><small>${daysRemaining} jour(s) restant(s)</small>
                        </div>
                    ` : `
                        <div class="status-badge status-inactive">
                            ❌ Pas d'abonnement
                        </div>
                        <br><br>
                        <button class="activate-btn" onclick="activateSubscription(${user.id})">
                            🚀 Activer l'abonnement
                        </button>
                    `}
                </div>
            `;
            
            return card;
        }

        // Activation d'un abonnement
        function activateSubscription(userId) {
            if (!confirm('Êtes-vous sûr de vouloir activer l\'abonnement pour cet utilisateur ?')) {
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '../server/activate.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                alert('✅ Abonnement activé avec succès !');
                                loadUsers(); // Recharger la liste
                            } else {
                                alert('❌ Erreur : ' + response.message);
                            }
                        } catch (e) {
                            alert('❌ Erreur lors de l\'activation');
                        }
                    } else {
                        alert('❌ Erreur de connexion');
                    }
                }
            };
            
            xhr.send('action=activate&user_id=' + userId);
        }

        // Fonctions utilitaires
        function isSubscriptionExpired(subscriptionDate) {
            if (!subscriptionDate) return true;
            const expDate = new Date(subscriptionDate);
            const today = new Date();
            return expDate < today;
        }

        function getDaysRemaining(subscriptionDate) {
            if (!subscriptionDate) return 0;
            const expDate = new Date(subscriptionDate);
            const today = new Date();
            const diffTime = expDate - today;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return Math.max(0, diffDays);
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR');
        }

        function showLoading(show) {
            document.getElementById('loading').style.display = show ? 'flex' : 'none';
        }

        function showNoResults() {
            document.getElementById('usersContainer').innerHTML = '';
            document.getElementById('no-results').style.display = 'block';
        }

        function updateStats() {
            const total = allUsers.length;
            const active = allUsers.filter(user => 
                user.abonement && !isSubscriptionExpired(user.abonement)
            ).length;
            const expired = total - active;
            
            animateNumber('total-users', total);
            animateNumber('active-subscriptions', active);
            animateNumber('expired-subscriptions', expired);
        }

        function animateNumber(elementId, targetNumber) {
            const element = document.getElementById(elementId);
            const startNumber = 0;
            const duration = 1000;
            const startTime = performance.now();
            
            function updateNumber(currentTime) {
                const elapsedTime = currentTime - startTime;
                const progress = Math.min(elapsedTime / duration, 1);
                const currentNumber = Math.floor(startNumber + (targetNumber - startNumber) * progress);
                
                element.textContent = currentNumber;
                
                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                }
            }
            
            requestAnimationFrame(updateNumber);
        }
    </script>
</body>
</html>
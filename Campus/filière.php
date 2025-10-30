<?php
// Connexion à la base de données
require('../server/index.php');
if($res['role'] != 1){
  header('location:paramètre');
  exit;
}

// Récupérer toutes les filières distinctes de la table utilisateur
$query_filieres = "
    SELECT 
        filière,
        COUNT(*) as nombre_utilisateur
    FROM utilisateur
    WHERE filière IS NOT NULL AND filière != ''
    GROUP BY filière
    ORDER BY nombre_utilisateur DESC
";

$stmt_filieres = $db->prepare($query_filieres);
$stmt_filieres->execute();
$filiere = $stmt_filieres->fetchAll(PDO::FETCH_ASSOC);

// Fonction pour compter les devoirs par filière
function compterDevoirsParFiliere($db, $filiere) {
    $query = "SELECT COUNT(*) as nombre_devoirs FROM devoir WHERE filière = :filiere";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':filiere', $filiere);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['nombre_devoirs'];
}

// Récupérer tous les utilisateurs
$query_users = "
    SELECT 
        id_unique,
        nom,
        prenom,
        numero,
        filière,
        email
    FROM utilisateur
    ORDER BY filière, nom
";

$stmt_users = $db->prepare($query_users);
$stmt_users->execute();
$utilisateur = $stmt_users->fetchAll(PDO::FETCH_ASSOC);

// Calculer les totaux
$total_utilisateur = count($utilisateur);
$total_devoirs = 0;
foreach ($filiere as $fil) {
    $total_devoirs += compterDevoirsParFiliere($db, $fil['filière']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Filières</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
        }

        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(30, 64, 175, 0.3);
            margin-bottom: 40px;
            text-align: center;
        }

        .header h1 {
            color: #ffffff;
            font-size: 2.8em;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            color: #dbeafe;
            font-size: 1.2em;
        }

        .stats-main {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-main {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: white;
            text-align: center;
        }

        .stat-main:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.4);
        }

        .stat-main h3 {
            font-size: 1.1em;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .stat-main .value {
            font-size: 3em;
            font-weight: 700;
        }

        .section-title {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 25px 35px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(37, 99, 235, 0.2);
        }

        .section-title h2 {
            font-size: 1.8em;
            margin-bottom: 5px;
        }

        .section-title p {
            opacity: 0.9;
            font-size: 1em;
        }

        .filieres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
            align-items: stretch;
        }

        .filiere-card {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.25);
            transition: all 0.3s ease;
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 180px;
        }

        .filiere-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transition: all 0.5s ease;
        }

        .filiere-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.4);
        }

        .filiere-card:hover::before {
            top: -25%;
            right: -25%;
        }

        .filiere-name {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
            text-align: center;
            word-wrap: break-word;
        }

        .filiere-stats {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .filiere-stat {
            flex: 1;
            background: rgba(255, 255, 255, 0.2);
            padding: 20px 15px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .filiere-stat-label {
            font-size: 0.85em;
            opacity: 0.9;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filiere-stat-value {
            font-size: 2em;
            font-weight: 700;
        }

        .table-container {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 25px;
            box-shadow: 0 15px 50px rgba(37, 99, 235, 0.3);
            overflow: hidden;
            padding: 3px;
        }

        .table-wrapper {
            background: white;
            border-radius: 23px;
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 35px 40px;
        }

        .table-header h2 {
            font-size: 2em;
            margin-bottom: 8px;
        }

        .table-header p {
            opacity: 0.95;
            font-size: 1.05em;
        }

        .filter-section {
            background: #f0f9ff;
            padding: 25px 40px;
            border-bottom: 2px solid #bfdbfe;
        }

        .filter-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .filter-group label {
            font-weight: 600;
            color: #1e40af;
            font-size: 1em;
        }

        .filter-group select {
            padding: 12px 20px;
            border: 2px solid #3b82f6;
            border-radius: 12px;
            font-size: 1em;
            color: #1e40af;
            font-weight: 600;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 200px;
        }

        .filter-group select:hover {
            border-color: #1e40af;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);
        }

        .filter-group select:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: #eff6ff;
        }

        thead th {
            padding: 20px 25px;
            text-align: left;
            color: #1e40af;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 1px;
            border-bottom: 3px solid #3b82f6;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: #f0f9ff;
        }

        tbody td {
            padding: 20px 25px;
            color: #1f2937;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 700;
            color: #1e40af;
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .user-id {
            color: #6b7280;
            font-size: 0.9em;
        }

        .filiere-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }

        .numero-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 15px;
            font-size: 0.9em;
            font-weight: 600;
            background: #dbeafe;
            color: #1e40af;
        }

        .no-data {
            text-align: center;
            padding: 80px 20px;
            color: #6b7280;
        }

        .no-data svg {
            width: 100px;
            height: 100px;
            margin-bottom: 25px;
            color: #3b82f6;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .header h1 {
                font-size: 2em;
            }

            .filieres-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.85em;
            }

            thead th, tbody td {
                padding: 15px 12px;
            }

            .filter-group {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group select {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🎓 Administration des Filières</h1>
            <p>Vue d'ensemble des utilisateurs et devoirs par filière</p>
        </div>

        <!-- Statistiques principales -->
        <div class="stats-main">
            <div class="stat-main">
                <h3>👥 Total Utilisateurs</h3>
                <div class="value"><?php echo $total_utilisateur; ?></div>
            </div>
            <div class="stat-main">
                <h3>📚 Total Filières</h3>
                <div class="value"><?php echo count($filiere); ?></div>
            </div>
            <div class="stat-main">
                <h3>📝 Total Devoirs</h3>
                <div class="value"><?php echo number_format($total_devoirs, 0, ',', ' '); ?></div>
            </div>
        </div>

        <!-- Section Filières -->
        <div class="section-title">
            <h2>📊 Statistiques par Filière</h2>
            <p>Nombre d'utilisateurs et de devoirs pour chaque filière</p>
        </div>

        <div class="filieres-grid">
            <?php foreach ($filiere as $fil): ?>
                <?php 
                    $nombre_devoirs = compterDevoirsParFiliere($db, $fil['filière']);
                ?>
                <div class="filiere-card">
                    <div class="filiere-name"><?php echo htmlspecialchars($fil['filière']); ?></div>
                    <div class="filiere-stats">
                        <div class="filiere-stat">
                            <div class="filiere-stat-label">👥 Inscrits</div>
                            <div class="filiere-stat-value"><?php echo $fil['nombre_utilisateur']; ?></div>
                        </div>
                        <div class="filiere-stat">
                            <div class="filiere-stat-label">📝 Devoirs</div>
                            <div class="filiere-stat-value"><?php echo number_format($nombre_devoirs, 0, ',', ' '); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Section Liste des Utilisateurs -->
        <div class="section-title">
            <h2>👥 Liste Complète des Utilisateurs</h2>
            <p>Tous les utilisateurs inscrits avec leurs informations</p>
        </div>

        <div class="table-container">
            <div class="table-wrapper">
                <div class="table-header">
                    <h2>📋 Base de Données Utilisateurs</h2>
                    <p>Filtrez et consultez tous les utilisateurs par filière</p>
                </div>

                <div class="filter-section">
                    <div class="filter-group">
                        <label for="filiere-filter">🔍 Filtrer par filière :</label>
                        <select id="filiere-filter" onchange="filtrerParFiliere()">
                            <option value="all">Toutes les filières</option>
                            <?php foreach ($filiere as $fil): ?>
                                <option value="<?php echo htmlspecialchars($fil['filière']); ?>">
                                    <?php echo htmlspecialchars($fil['filière']); ?> 
                                    (<?php echo $fil['nombre_utilisateur']; ?> utilisateurs)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <?php if (count($utilisateur) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Utilisateur</th>
                                <th>Numéro</th>
                                <th>Email</th>
                                <th>Filière</th>
                            </tr>
                        </thead>
                        <tbody id="tableau-utilisateurs">
                            <?php foreach ($utilisateur as $index => $user): ?>
                                <tr data-filiere="<?php echo htmlspecialchars($user['filière'] ?? ''); ?>" class="user-row">
                                    <td><strong style="color: #3b82f6; font-size: 1.1em;"><?php echo $index + 1; ?></strong></td>
                                    <td>
                                        <div class="user-info">
                                            <span class="user-name"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></span>
                                            <span class="user-id">ID: <?php echo htmlspecialchars($user['id_unique']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="numero-badge"><?php echo htmlspecialchars($user['numero']); ?></span>
                                    </td>
                                    <td style="color: #6b7280;">
                                        <?php echo htmlspecialchars($user['email'] ?? 'Non renseigné'); ?>
                                    </td>
                                    <td>
                                        <span class="filiere-badge"><?php echo htmlspecialchars($user['filière'] ?? 'Non renseignée'); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <h3>Aucun utilisateur trouvé</h3>
                        <p>Les utilisateurs apparaîtront ici dès leur inscription.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function filtrerParFiliere() {
            const filiereSelectionnee = document.getElementById('filiere-filter').value;
            const lignes = document.querySelectorAll('#tableau-utilisateurs tr');
            let compteur = 1;
            
            lignes.forEach((ligne) => {
                const filiereUtilisateur = ligne.getAttribute('data-filiere');
                
                if (filiereSelectionnee === 'all' || filiereUtilisateur === filiereSelectionnee) {
                    ligne.style.display = '';
                    // Réindexer les lignes visibles
                    const numero = ligne.querySelector('strong');
                    if (numero) {
                        numero.textContent = compteur;
                        compteur++;
                    }
                } else {
                    ligne.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
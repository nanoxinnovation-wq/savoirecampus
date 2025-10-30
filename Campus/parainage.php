<?php
// Connexion à la base de données
// Assurez-vous que $db est déjà initialisé avec votre connexion PDO
require('../server/index.php');
if($res['role'] != 1){
  header('location:paramètre');
  exit;
}

$query = "
    SELECT 
        numero,
        COUNT(*) as nombre_apparitions,
        (COUNT(*) * 200) as montant_fcfa
    FROM parainage
    GROUP BY numero
    ORDER BY nombre_apparitions DESC
";

$stmt = $db->prepare($query);
$stmt->execute();
$resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction pour récupérer le nom et prénom d'un utilisateur par son numéro
function getUtilisateurByNumero($db, $numero) {
    $query = "SELECT nom, prenom, id_unique FROM utilisateur WHERE numero = :numero LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':numero', $numero);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Calcul du total général
$total_apparitions = 0;
$total_montant = 0;
$total_a_payer = 0;
foreach ($resultats as $resultat) {
    $total_apparitions += $resultat['nombre_apparitions'];
    $total_montant += $resultat['montant_fcfa'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Parrainages</title>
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

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: white;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.4);
        }

        .stat-card h3 {
            font-size: 1em;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .stat-card .value {
            font-size: 2.5em;
            font-weight: 700;
        }

        .stat-card.red {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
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

        tbody tr.paid {
            background: #f0fdf4;
            opacity: 0.7;
        }

        tbody tr.paid:hover {
            background: #dcfce7;
        }

        tbody td {
            padding: 25px;
            color: #1f2937;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 700;
            color: #1e40af;
            font-size: 1.15em;
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }

        .user-name.paid {
            text-decoration: line-through;
            color: #16a34a;
        }

        .user-id {
            color: #6b7280;
            font-size: 0.9em;
        }

        .numero-badge {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .apparitions {
            font-weight: 700;
            color: #1e40af;
            font-size: 1.3em;
            background: #dbeafe;
            padding: 8px 16px;
            border-radius: 12px;
            display: inline-block;
        }

        .amount {
            font-weight: 800;
            color: #1e40af;
            font-size: 1.3em;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            padding: 10px 20px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
        }

        .amount.paid {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #16a34a;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-badge.pending {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-badge.paid {
            background: #dcfce7;
            color: #16a34a;
        }

        .btn-payer {
            padding: 10px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-payer.pending {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-payer.pending:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-payer.paid {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white;
            cursor: default;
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

        .no-data h3 {
            color: #1e40af;
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .header h1 {
                font-size: 2em;
            }

            table {
                font-size: 0.85em;
            }

            thead th, tbody td {
                padding: 15px 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>💰 Administration Parrainages</h1>
            <p>Gestion des paiements et statistiques complètes</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <h3>👥 Total Utilisateurs</h3>
                <div class="value"><?php echo count($resultats); ?></div>
            </div>
            <div class="stat-card">
                <h3>📊 Total Apparitions</h3>
                <div class="value"><?php echo number_format($total_apparitions, 0, ',', ' '); ?></div>
            </div>
            <div class="stat-card red">
                <h3>💸 À Payer</h3>
                <div class="value" id="montant-a-payer"><?php echo number_format($total_montant, 0, ',', ' '); ?> FCFA</div>
            </div>
            <div class="stat-card green">
                <h3>✅ Déjà Payé</h3>
                <div class="value" id="montant-paye">0 FCFA</div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-wrapper">
                <div class="table-header">
                    <h2>📋 Liste des Paiements</h2>
                    <p>Gérez les paiements de chaque utilisateur</p>
                </div>

                <?php if (count($resultats) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Utilisateur</th>
                                <th>Numéro</th>
                                <th>Apparitions</th>
                                <th>Montant Dû</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableau-utilisateurs">
                            <?php foreach ($resultats as $index => $resultat): ?>
                                <?php 
                                    $user_info = getUtilisateurByNumero($db, $resultat['numero']);
                                    $nom_complet = $user_info ? $user_info['prenom'] . ' ' . $user_info['nom'] : 'Utilisateur inconnu';
                                    $id_unique = $user_info ? $user_info['id_unique'] : 'N/A';
                                    $numero = $resultat['numero'];
                                ?>
                                <tr data-numero="<?php echo htmlspecialchars($numero); ?>" data-montant="<?php echo $resultat['montant_fcfa']; ?>">
                                    <td><strong style="color: #3b82f6; font-size: 1.2em;"><?php echo $index + 1; ?></strong></td>
                                    <td>
                                        <div class="user-info">
                                            <span class="user-name" data-numero="<?php echo htmlspecialchars($numero); ?>"><?php echo htmlspecialchars($nom_complet); ?></span>
                                            <span class="user-id">ID: <?php echo htmlspecialchars($id_unique); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="numero-badge"><?php echo htmlspecialchars($numero); ?></span>
                                    </td>
                                    <td>
                                        <span class="apparitions"><?php echo $resultat['nombre_apparitions']; ?>×</span>
                                    </td>
                                    <td>
                                        <span class="amount" data-numero="<?php echo htmlspecialchars($numero); ?>"><?php echo number_format($resultat['montant_fcfa'], 0, ',', ' '); ?> FCFA</span>
                                    </td>
                                    <td>
                                        <span class="status-badge pending" data-numero="<?php echo htmlspecialchars($numero); ?>">À Payer</span>
                                    </td>
                                    <td>
                                        <button class="btn-payer pending" onclick="marquerPayé('<?php echo htmlspecialchars($numero); ?>', <?php echo $resultat['montant_fcfa']; ?>)">
                                            Marquer Payé
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <h3>Aucune donnée disponible</h3>
                        <p>Les parrainages apparaîtront ici dès qu'ils seront enregistrés.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Initialiser les paiements depuis localStorage au chargement
        document.addEventListener('DOMContentLoaded', function() {
            chargerEtatPaiements();
            mettreAJourStatistiques();
        });

        function marquerPayé(numero, montant) {
            // Récupérer les paiements depuis localStorage
            let paiementsEffectues = JSON.parse(localStorage.getItem('paiementsEffectues') || '{}');
            
            // Vérifier si déjà payé
            if (paiementsEffectues[numero]) {
                alert('Cet utilisateur a déjà été marqué comme payé !');
                return;
            }

            // Confirmer le paiement
            if (confirm(`Confirmer le paiement de ${montant.toLocaleString('fr-FR')} FCFA pour le numéro ${numero} ?`)) {
                // Marquer comme payé
                paiementsEffectues[numero] = {
                    montant: montant,
                    date: new Date().toISOString()
                };
                
                // Sauvegarder dans localStorage
                localStorage.setItem('paiementsEffectues', JSON.stringify(paiementsEffectues));
                
                // Mettre à jour l'affichage
                appliquerStylePaye(numero);
                mettreAJourStatistiques();
                
                alert('✅ Paiement enregistré avec succès !');
            }
        }

        function appliquerStylePaye(numero) {
            // Trouver la ligne
            const ligne = document.querySelector(`tr[data-numero="${numero}"]`);
            if (!ligne) return;

            // Ajouter la classe paid à la ligne
            ligne.classList.add('paid');

            // Barrer le nom
            const userName = ligne.querySelector(`.user-name[data-numero="${numero}"]`);
            if (userName) userName.classList.add('paid');

            // Mettre à jour le montant
            const amount = ligne.querySelector(`.amount[data-numero="${numero}"]`);
            if (amount) amount.classList.add('paid');

            // Mettre à jour le badge de statut
            const statusBadge = ligne.querySelector(`.status-badge[data-numero="${numero}"]`);
            if (statusBadge) {
                statusBadge.classList.remove('pending');
                statusBadge.classList.add('paid');
                statusBadge.textContent = 'Payé ✓';
            }

            // Mettre à jour le bouton
            const button = ligne.querySelector('button');
            if (button) {
                button.classList.remove('pending');
                button.classList.add('paid');
                button.textContent = '✓ Payé';
                button.disabled = true;
                button.style.cursor = 'not-allowed';
            }
        }

        function chargerEtatPaiements() {
            const paiementsEffectues = JSON.parse(localStorage.getItem('paiementsEffectues') || '{}');
            
            // Appliquer les styles pour tous les paiements enregistrés
            Object.keys(paiementsEffectues).forEach(numero => {
                appliquerStylePaye(numero);
            });
        }

        function mettreAJourStatistiques() {
            const paiementsEffectues = JSON.parse(localStorage.getItem('paiementsEffectues') || '{}');
            
            // Calculer le montant total payé
            let montantPaye = 0;
            Object.values(paiementsEffectues).forEach(paiement => {
                montantPaye += paiement.montant;
            });

            // Calculer le montant restant à payer
            let montantTotal = 0;
            document.querySelectorAll('tr[data-montant]').forEach(ligne => {
                montantTotal += parseInt(ligne.getAttribute('data-montant'));
            });

            const montantAPayer = montantTotal - montantPaye;

            // Mettre à jour l'affichage
            document.getElementById('montant-paye').textContent = montantPaye.toLocaleString('fr-FR') + ' FCFA';
            document.getElementById('montant-a-payer').textContent = montantAPayer.toLocaleString('fr-FR') + ' FCFA';
        }
    </script>
</body>
</html>
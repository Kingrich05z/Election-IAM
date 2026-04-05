<?php
session_start();
require_once 'db_connect.php';
require_once 'sup-admin/functions.php';

// Récupération de l'annonce active
$announcement = getActiveAnnouncement();

// Vérification si les résultats sont publiés
$results_published = isResultsPublished();

// Chargement des données des candidats depuis la base de données
try {
    $stmt = $pdo->query("SELECT * FROM candidats ORDER BY votes DESC");
    $candidats = $stmt->fetchAll();
    
    // Calcul du total des votes
    $total_votes = 0;
    foreach ($candidats as $candidat) {
        $total_votes += (int)($candidat['votes'] ?? 0);
    }
} catch (PDOException $e) {
    $candidats = [];
    $total_votes = 0;
}

// Calcul spécifique de l'heure de publication officielle (Fin + 1h)
$stmt_cfg = $pdo->query("SELECT config_key, config_value FROM system_config WHERE config_key IN ('election_date', 'closing_time')");
$config_res = $stmt_cfg->fetchAll(PDO::FETCH_KEY_PAIR);

// Récupérer le tour actuel
$stmt_round = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'current_round'");
$stmt_round->execute();
$round = $stmt_round->fetchColumn() ?: 1;

$end_datetime = new DateTime(($config_res['election_date'] ?? date('Y-m-d')) . ' ' . ($config_res['closing_time'] ?? '18:00'));
$publish_dt = clone $end_datetime;
$publish_dt->modify('+1 hour'); // Ajout de l'heure de battement demandée
$target_time = $publish_dt->format('H:i');
$target_date = $publish_dt->format('d/m/Y');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats en Temps Réel - AGE IAM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #1a5c2e;
            --accent-green: #8db542;
            --light-green: #b4cc42;
            --dark-bg: #0a1411;
            --text-white: #ffffff;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-bg) 100%);
            color: var(--text-white);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(141, 181, 66, 0.3);
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 { color: var(--light-green); }
        .total-badge {
            background: var(--accent-green);
            color: var(--primary-green);
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }
        .candidate-result {
            margin-bottom: 25px;
        }
        .candidate-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .progress-bar-bg {
            background: rgba(255, 255, 255, 0.1);
            height: 25px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(141, 181, 66, 0.2);
        }
        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-green), var(--light-green));
            transition: width 1s ease-in-out;
            display: flex;
            align-items: center;
            padding-left: 15px;
            color: var(--primary-green);
            font-size: 0.85rem;
            font-weight: bold;
        }
        .back-btn {
            display: inline-block;
            margin-top: 30px;
            text-decoration: none;
            color: var(--accent-green);
            border: 1px solid var(--accent-green);
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: var(--accent-green);
            color: var(--primary-green);
        }
        .waiting-results {
            text-align: center;
            padding: 50px 20px;
        }
        .waiting-results i {
            color: var(--accent-green);
            margin-bottom: 20px;
            opacity: 0.8;
        }
        .waiting-results h2 {
            color: var(--light-green);
            margin-bottom: 15px;
            font-size: 1.8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Affichage de l'annonce du Super-Admin -->
        <?php if (isset($announcement['announcement_active']) && $announcement['announcement_active'] == '1'): ?>
            <div id="announcementBanner" style="background: rgba(141, 181, 66, 0.15); color: #ffffff; padding: 20px; border-radius: 12px; margin-bottom: 30px; border: 1.5px solid var(--accent-green); position: relative; animation: fadeIn 0.5s ease-out;">
                <div style="display: flex; align-items: flex-start; gap: 15px;">
                    <i class="fas fa-bullhorn" style="color: var(--accent-green); font-size: 1.5rem; margin-top: 3px;"></i>
                    <div style="flex: 1;">
                        <strong style="display: block; font-size: 1.1rem; color: var(--light-green); margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px;">
                            <?php echo htmlspecialchars($announcement['announcement_title']); ?>
                        </strong>
                        <p style="margin: 0; line-height: 1.5; opacity: 0.9;"><?php echo nl2br(htmlspecialchars($announcement['announcement_content'])); ?></p>
                    </div>
                    <button onclick="this.parentElement.parentElement.style.display='none'" style="background: none; border: none; color: var(--accent-green); cursor: pointer; font-size: 1.2rem; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"><i class="fas fa-times"></i></button>
                </div>
            </div>
        <?php endif; ?>

        <div class="header">
            <h1><i class="fas fa-chart-pie"></i> Statistiques du Scrutin - TOUR <?php echo $round; ?></h1>
            <div class="total-badge">
                Total des suffrages : <?php echo $total_votes; ?>
            </div>
        </div>

        <?php if (!$results_published): ?>
            <div class="waiting-results">
                <i class="fas fa-clock fa-4x"></i>
                <h2>Scrutin en cours</h2>
                <p>Les résultats ne sont pas encore disponibles en temps réel. Ils seront proclamés officiellement par la Commission Électorale une fois le scrutin clôturé et validé.</p>
                <p style="margin-top: 15px; color: var(--light-green); font-weight: bold; font-size: 1.1rem; border: 1px dashed var(--accent-green); padding: 10px; border-radius: 8px;">
                    <i class="fas fa-bullhorn"></i> Proclamation prévue le <?php echo $target_date; ?> à <?php echo $target_time; ?>
                </p>
                <p style="margin-top: 20px; font-size: 0.9rem; color: var(--accent-green); font-weight: 600;">Merci de votre patience.</p>
            </div>
        <?php elseif (empty($candidats)): ?>
            <p style="text-align: center;">Aucune donnée disponible pour le moment.</p>
        <?php else: ?>
            <?php foreach ($candidats as $candidat): 
                $votes = (int)($candidat['votes'] ?? 0);
                $percent = ($total_votes > 0) ? round(($votes / $total_votes) * 100, 1) : 0;
            ?>
                <div class="candidate-result">
                    <div class="candidate-info">
                        <span>
                            <i class="fas fa-user"></i> 
                            <?php echo htmlspecialchars($candidat['nom_candidat']); ?> 
                            <small>(<?php echo htmlspecialchars($candidat['nom_parti']); ?>)</small>
                        </span>
                        <span><?php echo $votes; ?> voix</span>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: <?php echo $percent; ?>%; background: <?php echo htmlspecialchars($candidat['couleur'] ?: 'var(--accent-green)'); ?>; color: #fff; min-width: <?php echo ($votes > 0) ? '20px' : '0'; ?>;">
                            <?php echo ($percent > 10) ? $percent . '%' : ''; ?>
                        </div>
                    </div>
                    <?php if ($percent <= 5): ?>
                        <small style="display:block; margin-top:5px;"><?php echo $percent; ?>%</small>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div style="text-align: center;">
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </div>

    <script>
        // Rafraîchissement automatique toutes les 30 secondes
        setTimeout(() => { window.location.reload(); }, 30000);
    </script>
</body>
</html>
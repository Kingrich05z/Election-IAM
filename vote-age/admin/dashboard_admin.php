<?php
session_start();

// Vérification de sécurité : si pas de session, retour au login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once '../sup-admin/functions.php';
require_once '../db_connect.php';

// Variables du dashboard
$admin_name = htmlspecialchars($_SESSION['admin_nom'] ?? 'Administrateur');
$login_time = $_SESSION['login_time'] ?? date('Y-m-d H:i:s');

// Récupération des statistiques réelles depuis la base de données
try {
    $levels = [
        'Licence' => 'licence',
        'Master' => 'master',
        'Administration' => 'admin'
    ];
    
    $stats = [];
    $total_votes = 0;
    
    foreach ($levels as $db_val => $key) {
        $stmt_total = $pdo->prepare("SELECT COUNT(*) FROM votants WHERE niveau = ?");
        $stmt_total->execute([$db_val]);
        $stats[$key . '_total'] = $stmt_total->fetchColumn();
        
        $stmt_votes = $pdo->prepare("SELECT COUNT(*) FROM votants WHERE niveau = ? AND a_vote = 1");
        $stmt_votes->execute([$db_val]);
        $stats[$key . '_votes'] = $stmt_votes->fetchColumn();
        
        $total_votes += $stats[$key . '_votes'];
    }
    $stats['total_votes'] = $total_votes;
    
    // Récupérer les candidats pour les résultats
    $stmt_cands = $pdo->query("SELECT * FROM candidats ORDER BY votes DESC");
    $candidats = $stmt_cands->fetchAll();
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

// Récupérer la configuration du système
$stmt_cfg = $pdo->query("SELECT config_key, config_value FROM system_config WHERE config_key IN ('election_date', 'closing_time')");
$system_config = $stmt_cfg->fetchAll(PDO::FETCH_KEY_PAIR);

$closing_datetime = ($system_config['election_date'] ?? date('Y-m-d')) . ' ' . ($system_config['closing_time'] ?? '18:00');
$stats['time_remaining'] = '--:--:--';

// Log de visite du dashboard
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['logged'])) {
    logAction($admin_name, 'DASHBOARD_VISIT', 'Accès au dashboard administrateur', 0);
    header("Location: dashboard_admin.php?logged=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panneau d'Administration - CEI</title>
    <link rel="stylesheet" href="style_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* Logout button in header */
        .logout-btn {
            background: linear-gradient(to right, #ff6666, #ff3333);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 102, 102, 0.3);
        }
    </style>
</head>
<body ondragstart="return false" oncopy="return false" oncut="return false" onpaste="return false">

    <header class="admin-header">
        <div class="header-left">
            <img src="../images/cei_log.jpeg" alt="CEI" class="mini-logo">
            <div>
                <h2><i class="fas fa-chart-bar"></i> PANNEAU D'ADMINISTRATION</h2>
            </div>
        </div>
        <div class="user-profile">
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div style="text-align: left;">
                    <div style="font-size: 0.8rem; opacity: 0.7;">Connecté en tant que</div>
                    <div><?php echo $admin_name; ?></div>
                </div>
            </div>
            <a href="admin_logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </header>

    <div class="container">
        <nav class="sidebar">
            <a href="../index.php" title="Accueil"><i class="fas fa-home"></i></a>
            <a href="#" title="Actualiser" onclick="location.reload()"><i class="fas fa-redo"></i></a>
            <a href="view_rules.php" title="Réglements"><i class="fas fa-file-alt"></i></a>
        </nav>

        <main class="content">
            <!-- Statistiques de vote -->
            <section class="stats-card">
                <h3><i class="fas fa-bar-chart"></i> NOMBRE DE VOTANTS</h3>
                <div class="stats-details">
                    <p>
                        SUR <strong><?php echo $stats['licence_total']; ?></strong> ÉTUDIANT INSCRIT EN LICENCE, 
                        <strong><?php echo $stats['licence_votes']; ?></strong> ONT VOTÉ(E)S 
                        <strong style="color: var(--accent-green);">(<?php echo ($stats['licence_total'] > 0) ? round($stats['licence_votes'] / $stats['licence_total'] * 100) : 0; ?>%)</strong>
                    </p>
                    <hr>
                    <p>
                        SUR <strong><?php echo $stats['master_total']; ?></strong> ÉTUDIANT INSCRIT EN MASTER, 
                        <strong><?php echo $stats['master_votes']; ?></strong> ONT VOTÉ(E)S 
                        <strong style="color: var(--accent-green);">(<?php echo ($stats['master_total'] > 0) ? round($stats['master_votes'] / $stats['master_total'] * 100) : 0; ?>%)</strong>
                    </p>
                    <hr>
                    <p>
                        SUR <strong><?php echo $stats['admin_total']; ?></strong> MEMBRE D'ADMINISTRATION DISPONIBLE, 
                        <strong><?php echo $stats['admin_votes']; ?></strong> ONT VOTÉ(E)S 
                        <strong style="color: var(--accent-green);">(<?php echo ($stats['admin_total'] > 0) ? round($stats['admin_votes'] / $stats['admin_total'] * 100) : 0; ?>%)</strong>
                    </p>
                </div>
            </section>

            <!-- Résultats en temps réel -->
            <section class="realtime-results">
                <h3><i class="fas fa-poll"></i> STATUTS DES VOTES EN TEMPS RÉELS</h3>
                
                <?php foreach ($candidats as $cand): 
                    $percent = ($stats['total_votes'] > 0) ? round(($cand['votes'] / $stats['total_votes']) * 100) : 0;
                ?>
                <div class="vote-bar-container">
                    <div class="party-label" style="color: <?php echo htmlspecialchars($cand['couleur']); ?>">
                        <i class="fas fa-circle"></i> <?php echo htmlspecialchars($cand['nom_parti']); ?>
                    </div>
                    <div class="progress-bg">
                        <div class="progress-fill" style="width: <?php echo $percent; ?>%; background-color: <?php echo htmlspecialchars($cand['couleur']); ?>"></div>
                    </div>
                    <span class="percentage"><?php echo $percent; ?>%</span>
                </div>
                <?php endforeach; ?>
            </section>
        </main>
    </div>

    <footer class="timer-footer">
        <div class="timer-badge">
            <span class="hours" id="admin-timer"><i class="fas fa-hourglass-end"></i> <?php echo $stats['time_remaining']; ?></span>
            RESTANT AVANT LA FIN DES ÉLECTIONS
        </div>
    </footer>

    <script>
        // Bloquer les actions de sécurité
        document.addEventListener('contextmenu', e => e.preventDefault());
        
        // Blur lors de perte de focus (sécurité)
        window.addEventListener('blur', () => {
            document.body.style.filter = 'blur(20px)';
        });
        window.addEventListener('focus', () => {
            document.body.style.filter = 'none';
        });

        // Gestion du Timer en temps réel
        const closingTarget = new Date("<?php echo $closing_datetime; ?>").getTime();
        
        function updateAdminTimer() {
            const now = new Date().getTime();
            const diff = closingTarget - now;
            const display = document.getElementById("admin-timer");
            
            if (diff < 0) {
                display.innerHTML = "<i class='fas fa-lock'></i> SCRUTIN TERMINÉ";
                return;
            }
            
            const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((diff % (1000 * 60)) / 1000);
            
            display.innerHTML = `<i class="fas fa-hourglass-end"></i> ${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        }
        
        setInterval(updateAdminTimer, 1000);
        updateAdminTimer();
    </script>
</body>
</html>
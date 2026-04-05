<?php
session_start();
require_once '../db_connect.php'; // Ajustez le chemin si nécessaire
require_once 'functions.php'; // Pour logAction et secureSession

// Assurez-vous que seul le super-admin peut accéder à cette page
secureSession();

$message = '';
$error = '';

// Gérer la requête POST pour sauvegarder la configuration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Mise à jour du mode maintenance
        $maintenance_mode = isset($_POST['maintenance_mode']) ? '1' : '0';
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('maintenance_mode', ?)");
        $stmt->execute([$maintenance_mode]);
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_UPDATE', "Mode Maintenance défini sur: " . ($maintenance_mode == '1' ? 'ON' : 'OFF'));

        // Mise à jour de l'activation du vote
        $enable_voting = isset($_POST['enable_voting']) ? '1' : '0';
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('enable_voting', ?)");
        $stmt->execute([$enable_voting]);
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_UPDATE', "Vote activé défini sur: " . ($enable_voting == '1' ? 'ON' : 'OFF'));

        // Mise à jour de la date de l'élection
        $election_date = $_POST['election_date'] ?? date('Y-m-d');
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('election_date', ?)");
        $stmt->execute([$election_date]);
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_UPDATE', "Date de l'élection définie sur: " . $election_date);

        // Mise à jour de l'heure de clôture
        $closing_time = $_POST['closing_time'] ?? '18:00';
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('closing_time', ?)");
        $stmt->execute([$closing_time]);
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_UPDATE', "Heure de clôture définie sur: " . $closing_time);

        // Mise à jour du statut de publication des résultats (uniquement si explicitement défini, sinon géré par publishResults())
        $results_published = isset($_POST['results_published']) ? '1' : '0';
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('results_published', ?)");
        $stmt->execute([$results_published]);
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_UPDATE', "Résultats publiés définis sur: " . ($results_published == '1' ? 'ON' : 'OFF'));

        // Mise à jour du tour actuel
        $current_round = (int)($_POST['current_round'] ?? 1);
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('current_round', ?)");
        $stmt->execute([$current_round]);
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_UPDATE', "Tour actuel défini sur: " . $current_round);

        $pdo->commit();
        $message = "Configuration mise à jour avec succès!";

    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la mise à jour de la configuration: " . $e->getMessage();
        logAction($_SESSION['user'] ?? 'Super-Admin', 'CONFIG_ERROR', "Échec de la mise à jour de la config: " . $e->getMessage(), 1);
    }
}

// Charger la configuration actuelle pour l'affichage dans le formulaire
$current_config = [];
try {
    $stmt_config = $pdo->query("SELECT config_key, config_value FROM system_config");
    while ($row = $stmt_config->fetch()) {
        $current_config[$row['config_key']] = $row['config_value'];
    }
} catch (PDOException $e) {
    error_log("Failed to load system config in super_edit_config.php: " . $e->getMessage());
    $error = "Impossible de charger la configuration actuelle.";
}

// Valeurs par défaut si non trouvées dans la DB
$maintenance_mode_checked = ($current_config['maintenance_mode'] ?? '0') == '1' ? 'checked' : '';
$enable_voting_checked = ($current_config['enable_voting'] ?? '0') == '1' ? 'checked' : '';
$election_date_value = $current_config['election_date'] ?? date('Y-m-d');
$closing_time_value = $current_config['closing_time'] ?? '18:00';
$results_published_checked = ($current_config['results_published'] ?? '0') == '1' ? 'checked' : '';
$current_round_value = $current_config['current_round'] ?? 1;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - Configuration Système</title>
    <link rel="stylesheet" href="style_super_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #1a5c2e;
            --accent-green: #8db542;
            --light-green: #b4cc42;
            --dark-bg: #0a1411;
            --danger: #dc3545;
        }

        body {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-bg) 100%);
            color: white;
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .config-wrapper {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            animation: fadeIn 0.5s ease;
        }

        .config-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }

        .config-title {
            color: var(--light-green);
            font-size: 1.8rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(141, 181, 66, 0.2);
            padding-bottom: 15px;
        }

        .section-title {
            color: var(--accent-green);
            font-size: 1.2rem;
            margin: 25px 0 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
        }

        input[type="date"], input[type="time"], input[type="number"] {
            width: 100%;
            padding: 12px;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(141, 181, 66, 0.4);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--light-green);
            box-shadow: 0 0 10px rgba(180, 204, 66, 0.2);
        }

        /* Toggle Switch Styling */
        .switch-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.03);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }

        .switch input { opacity: 0; width: 0; height: 0; }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(255,255,255,0.1);
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px; width: 18px;
            left: 4px; bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider { background-color: var(--accent-green); }
        input:checked + .slider:before { transform: translateX(24px); }

        .btn-save {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--accent-green) 0%, var(--light-green) 100%);
            color: var(--primary-green);
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            margin-top: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(141, 181, 66, 0.3);
        }

        .action-card {
            margin-top: 30px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 15px;
            padding: 20px;
        }

        .btn-action {
            padding: 12px 20px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            background: transparent;
            color: white;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-publish:hover { background: rgba(141, 181, 66, 0.2); border-color: var(--accent-green); }
        .btn-danger-reset:hover { background: rgba(220, 53, 69, 0.2); border-color: #ff4444; }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .message { background: rgba(40, 167, 69, 0.2); border: 1px solid #28a745; color: #71dd8a; }
        .error { background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545; color: #ff858d; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="config-wrapper">
        <div style="margin-bottom: 20px;">
            <a href="super_dashboard.php" style="color: var(--accent-green); text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Retour au Dashboard
            </a>
        </div>

        <div class="config-card">
            <h1 class="config-title"><i class="fas fa-tools"></i> Paramètres du Système</h1>

            <?php if ($message): ?>
                <div class="alert message"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form action="super_edit_config.php" method="POST">
                <h2 class="section-title">Disponibilité</h2>
                <div class="switch-group">
                    <div>
                        <strong>Mode Maintenance</strong><br>
                        <small style="color: rgba(255,255,255,0.6)">Bloque l'accès à tout le site</small>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="maintenance_mode" <?php echo $maintenance_mode_checked; ?>>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="switch-group">
                    <div>
                        <strong>Autoriser le Vote</strong><br>
                        <small style="color: rgba(255,255,255,0.6)">Permet aux étudiants de soumettre des bulletins</small>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="enable_voting" <?php echo $enable_voting_checked; ?>>
                        <span class="slider"></span>
                    </label>
                </div>

                <h2 class="section-title">Calendrier & Scrutin</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Date de l'Élection</label>
                        <input type="date" name="election_date" value="<?php echo htmlspecialchars($election_date_value); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Heure de Clôture</label>
                        <input type="time" name="closing_time" value="<?php echo htmlspecialchars($closing_time_value); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tour Actuel</label>
                        <input type="number" name="current_round" value="<?php echo htmlspecialchars($current_round_value); ?>" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>État des Résultats</label>
                        <div class="switch-group" style="background: transparent; padding: 5px 0;">
                            <span style="font-size: 0.9rem;">Publiés</span>
                            <label class="switch">
                                <input type="checkbox" name="results_published" <?php echo $results_published_checked; ?>>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-save"><i class="fas fa-save"></i> SAUVEGARDER LES MODIFICATIONS</button>
            </form>

            <h2 class="section-title">Actions Critiques</h2>
            <div class="action-card">
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <button type="button" onclick="publishResultsAction()" class="btn-action btn-publish">
                        <i class="fas fa-bullhorn"></i> PUBLIER LES RÉSULTATS
                    </button>
                    <button type="button" onclick="resetElectionAction()" class="btn-action btn-danger-reset">
                        <i class="fas fa-redo-alt"></i> RÉINITIALISER TOUTE L'ÉLECTION
                    </button>
                </div>
                <p style="margin-top: 15px; font-size: 0.85rem; color: #ff858d;">
                    <i class="fas fa-info-circle"></i> La réinitialisation efface tous les votes enregistrés.
                </p>
            </div>
        </div>

        <script>
            function publishResultsAction() {
                if (confirm("Êtes-vous sûr de vouloir publier les résultats ? Cela peut déclencher un 2ème tour si égalité.")) {
                    fetch('process_super_admin_actions.php', { // Assumant un script séparé pour les actions
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'action=publish_results'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            location.reload(); // Recharger pour refléter les changements
                        } else {
                            alert("Erreur: " + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Une erreur est survenue lors de la publication des résultats.");
                    });
                }
            }

            function resetElectionAction() {
                if (!confirm("⚠️ ATTENTION : Vous êtes sur le point de réinitialiser complètement l'élection. Cela va effacer tous les votes, dépublier les résultats, réinitialiser le tour et permettre de voter à nouveau.\n\nÊtes-vous ABSOLUMENT SÛR de vouloir continuer ? Cette action est irréversible.")) {
                    return;
                }
                if (!confirm("DERNIÈRE CHANCE : Confirmez-vous la réinitialisation complète de l'élection ?")) {
                    return;
                }

                fetch('process_super_admin_actions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=reset_election'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload(); // Recharger pour refléter les changements
                    } else {
                        alert("Erreur: " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Une erreur est survenue lors de la réinitialisation de l'élection.");
                });
            }
        </script>
    </div>
</body>
</html>
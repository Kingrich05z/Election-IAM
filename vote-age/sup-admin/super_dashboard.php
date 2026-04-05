<?php
// Démarrage de la session et sécurité
session_start();

// Vérification de l'authentification du super-admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    header("Location: super_admin_login.php");
    exit();
}

// Inclusion des fonctions
require_once 'functions.php';

// Vérifier si c'est la première visite du président
$is_first_visit = !isset($_SESSION['first_visit_seen']);
if ($is_first_visit) {
    $_SESSION['first_visit_seen'] = true;
}

// Récupération des données du dashboard
$stats = getDashboardStats();
$recent_actions = getRecentActions(5);

// Get enable_voting status
$enable_voting_status = '1'; // Default to enabled
try {
    $stmt_enable_voting = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'enable_voting'");
    $stmt_enable_voting->execute();
    $enable_voting_status = $stmt_enable_voting->fetchColumn() ?? '1';
} catch (PDOException $e) {
    error_log("Failed to load enable_voting status in super_dashboard.php: " . $e->getMessage());
}

// Logger l'accès au dashboard
logAction($_SESSION['user'] ?? 'System', 'DASHBOARD_ACCESS', 'Accès au panneau super-admin', 0);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panneau Super-Admin | IAM Elections</title>
    <link rel="stylesheet" href="style_super_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body ondragstart="return false" oncopy="return false" oncut="return false" onpaste="return false">
    <div class="dashboard-container">
        
        <!-- HEADER -->
        <header class="dashboard-header">
            <div class="header-content">
                <div class="header-left">
                    <img src="../images/cei_log.jpeg" alt="CEI Logo" class="header-logo">
                    <div class="header-title">
                        <h1><i class="fas fa-shield-alt"></i> SUPER-ADMIN</h1>
                        <p>Panneau de contrôle des élections</p>
                    </div>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['user'] ?? 'Master-Admin'); ?></span>
                    </div>
                    <a href="super_auth.php?logout=1" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>
        </header>

        <!-- STATS OVERVIEW -->
        <section class="stats-section">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-details">
                    <p class="stat-label">Votes enregistrés</p>
                    <p class="stat-value"><?php echo $stats['total_votes'] ?? 0; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-details">
                    <p class="stat-label">Électeurs</p>
                    <p class="stat-value"><?php echo $stats['total_electeurs'] ?? 0; ?></p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="stat-details">
                    <p class="stat-label">Participation</p>
                    <p class="stat-value"><?php echo $stats['participation_rate'] ?? 0; ?>%</p>
                </div>
            </div>
            <div class="stat-card timer-card">
                <div class="stat-icon danger">
                    <i class="fas fa-hourglass-end"></i>
                </div>
                <div class="stat-details">
                    <p class="stat-label">Temps restant</p>
                    <p class="stat-value" id="super-timer-display">--:--:--</p>
                </div>
            </div>
        </section>

        <!-- ACTION BUTTONS -->
        <section class="actions-section">
            <h2><i class="fas fa-tasks"></i> Actions rapides</h2>
            <div class="actions-grid">
                <button class="action-btn" onclick="openDemandes()">
                    <div class="action-icon"><i class="fas fa-bell"></i></div>
                    <div class="action-text">
                        <p class="action-title">Demandes d'accès</p>
                        <p class="action-desc">Gérer les demandes codes</p>
                    </div>
                </button>

                <button class="action-btn" onclick="openAdminsList()">
                    <div class="action-icon"><i class="fas fa-user-tie"></i></div>
                    <div class="action-text">
                        <p class="action-title">Liste des admins</p>
                        <p class="action-desc">Voir tous les administrateurs</p>
                    </div>
                </button>

                <button class="action-btn danger" onclick="openVoteControl()">
                    <div class="action-icon"><i class="fas fa-lock"></i></div>
                    <div class="action-text">
                        <p class="action-title">Contrôle des votes</p>
                        <p class="action-desc">Bloquer/débloquer les votes</p>
                    </div>
                </button>

                <button class="action-btn" onclick="openAnnouncement()">
                    <div class="action-icon"><i class="fas fa-speaker"></i></div>
                    <div class="action-text">
                        <p class="action-title">Annonces</p>
                        <p class="action-desc">Écrire une annonce publique</p>
                    </div>
                </button>

                <button class="action-btn" onclick="openArchives()">
                    <div class="action-icon"><i class="fas fa-archive"></i></div>
                    <div class="action-text">
                        <p class="action-title">Archives</p>
                        <p class="action-desc">Élections passées & Exports</p>
                    </div>
                </button>
            </div>
        </section>

        <!-- RESULTS SECTION -->
        <section class="results-section">
            <h2><i class="fas fa-chart-bar"></i> Résultats en direct</h2>
            <div class="results-wrapper">
                <?php if (!empty($stats['results'])): ?>
                    <?php foreach ($stats['results'] as $index => $party): ?>
                    <div class="result-row">
                        <div class="party-info">
                            <span class="party-label"><?php echo htmlspecialchars($party['name']); ?></span>
                            <span class="party-votes"><?php echo $party['votes']; ?> votes</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $party['percentage']; ?>%; background-color: <?php echo htmlspecialchars($party['couleur']); ?>">
                                <span class="percentage-text"><?php echo $party['percentage']; ?>%</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Aucune donnée disponible</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- FOOTER ACTIONS -->
        <footer class="dashboard-footer">
            <div class="footer-left">
                <button class="footer-btn secondary" onclick="window.location.href='../index.php'">
                    <i class="fas fa-home"></i> Accueil
                </button>
                <button class="footer-btn secondary" onclick="openHistoryModal()" style="position: relative;">
                    <i class="fas fa-history"></i> Historique
                    <span id="historyBadge" style="position: absolute; top: -8px; right: -8px; background: #dc1414; color: white; border-radius: 50%; width: 24px; height: 24px; display: none; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; border: 2px solid rgba(26, 92, 46, 0.95);">0</span>
                </button>
            </div>

            <button class="footer-btn primary" onclick="confirmPublish()"
                    <?php echo ($enable_voting_status === '1') ? 'disabled title="Veuillez bloquer les votes avant de publier les résultats."' : ''; ?>>
                <i class="fas fa-paper-plane"></i>
                <?php echo ($enable_voting_status === '1') ? 'BLOQUER LES VOTES PUIS PUBLIER' : 'PUBLIER LES RÉSULTATS'; ?>
            </button>

            <div class="footer-right">
                <button class="footer-btn secondary" onclick="window.location.href='super_edit_config.php'">
                    <i class="fas fa-cog"></i> Configuration
                </button>
            </div>
        </footer>
    </div>

    <!-- Announcement Modal -->
    <div class="modal-overlay" id="announcementModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 3000; align-items: center; justify-content: center;">
        <div class="modal-content" style="background: linear-gradient(135deg, #1a5c2e 0%, #0a1411 100%); border: 2px solid #8db542; border-radius: 20px; padding: 30px; width: 90%; max-width: 500px; color: white;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #8db542;"><i class="fas fa-bullhorn"></i> Publier une annonce</h2>
                <button onclick="closeAnnouncement()" style="background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem;"><i class="fas fa-times"></i></button>
            </div>
            <form id="announcementForm">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; color: #b4cc42; font-weight: 600;">Titre de l'annonce</label>
                    <input type="text" name="title" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #8db542; background: rgba(255,255,255,0.1); color: white;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 5px; color: #b4cc42; font-weight: 600;">Message</label>
                    <textarea name="content" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #8db542; background: rgba(255,255,255,0.1); color: white; min-height: 120px;"></textarea>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="deleteAnnouncementAction()" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ff4444; background: rgba(255,0,0,0.1); color: #ff4444; cursor: pointer; font-weight: 600;" title="Supprimer l'annonce actuelle">Supprimer</button>
                    <button type="button" onclick="closeAnnouncement()" style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ff6666; background: none; color: #ff6666; cursor: pointer; font-weight: 600;">Fermer</button>
                    <button type="submit" style="flex: 2; padding: 12px; border-radius: 8px; border: none; background: linear-gradient(to right, #8db542, #b4cc42); color: #1a5c2e; cursor: pointer; font-weight: 800;">PUBLIER LE MESSAGE</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Archives Modal -->
    <div class="modal-overlay" id="archivesModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 3000; align-items: center; justify-content: center;">
        <div class="modal-content" style="background: linear-gradient(135deg, #1a5c2e 0%, #0a1411 100%); border: 2px solid #8db542; border-radius: 20px; padding: 30px; width: 95%; max-width: 800px; color: white;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; color: #8db542;"><i class="fas fa-archive"></i> Archives Électorales</h2>
                <button onclick="closeArchives()" style="background: none; border: none; color: white; cursor: pointer; font-size: 1.5rem;"><i class="fas fa-times"></i></button>
            </div>
            
            <div style="max-height: 400px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #8db542; color: #b4cc42;">
                            <th style="padding: 12px;">Élection</th>
                            <th style="padding: 12px;">Date</th>
                            <th style="padding: 12px;">Votants</th>
                            <th style="padding: 12px;">Vainqueur</th>
                            <th style="padding: 12px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $archives = getArchivesList(); ?>
                        <?php foreach($archives as $arch): ?>
                        <tr style="border-bottom: 1px solid rgba(141, 181, 66, 0.2);">
                            <td style="padding: 12px;"><?php echo htmlspecialchars($arch['election_name']); ?></td>
                            <td style="padding: 12px;"><?php echo $arch['election_date']; ?></td>
                            <td style="padding: 12px;"><?php echo $arch['total_voters']; ?></td>
                            <td style="padding: 12px; color: #b4cc42;"><?php echo htmlspecialchars($arch['winner_name']); ?></td>
                            <td style="padding: 12px;">
                                <a href="export_archive.php?id=<?php echo $arch['id']; ?>" class="footer-btn secondary" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-file-excel"></i> Excel
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Security Layer -->
    <script>
        // Timer dynamique Super-Admin
        const targetDate = new Date("<?php echo $stats['closing_datetime']; ?>").getTime();
        
        function runSuperTimer() {
            const now = new Date().getTime();
            const dist = targetDate - now;
            const el = document.getElementById("super-timer-display");
            
            if (dist < 0) {
                el.textContent = "CLOS";
                el.parentElement.parentElement.classList.add('danger');
                return;
            }
            
            const hours = Math.floor((dist % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((dist % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((dist % (1000 * 60)) / 1000);
            
            el.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
        
        setInterval(runSuperTimer, 1000);
        runSuperTimer();

        // Auto-polling pour les mises à jour d'historique
        let logNotificationCount = 0;
        let lastLogCheck = new Date();

        setInterval(() => {
            fetch('activity_logs.php?action=get&limit=1')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.logs.length > 0) {
                        const latestLog = data.logs[0];
                        const logTime = new Date(latestLog.timestamp);
                        
                        // Si le log est plus récent que la dernière vérification
                        if (logTime > lastLogCheck) {
                            logNotificationCount++;
                            updateHistoryBadge();
                            
                            // Si c'est une action critique, afficher une notification
                            if (latestLog.is_warning) {
                                showNotification(latestLog);
                            }
                        }
                        lastLogCheck = new Date();
                    }
                });
        }, 5000); // Vérifier toutes les 5 secondes

        function updateHistoryBadge() {
            const badge = document.getElementById('historyBadge');
            if (badge && logNotificationCount > 0) {
                badge.style.display = 'inline-block';
                badge.textContent = logNotificationCount > 9 ? '9+' : logNotificationCount;
            }
        }

        function showNotification(log) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(to right, #dc1414, #8b0000);
                color: white;
                padding: 20px 25px;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(220, 20, 20, 0.5);
                z-index: 2000;
                animation: slideInRight 0.4s ease-out;
                font-weight: 600;
            `;
            notification.innerHTML = `
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>${log.type}</strong>
                        <p style="margin: 5px 0 0 0; font-size: 0.85rem; opacity: 0.9;">${log.details}</p>
                    </div>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.4s ease-out';
                setTimeout(() => notification.remove(), 400);
            }, 5000);
        }

        // Style pour les animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from { opacity: 0; transform: translateX(400px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes slideOutRight {
                from { opacity: 1; transform: translateX(0); }
                to { opacity: 0; transform: translateX(400px); }
            }
        `;
        document.head.appendChild(style);

        // Bloquer les actions de sécurité
        document.addEventListener('contextmenu', e => e.preventDefault());
        
        window.addEventListener('blur', () => {
            document.body.style.filter = 'blur(20px)';
        });
        window.addEventListener('focus', () => {
            document.body.style.filter = 'none';
        });

        document.addEventListener('keyup', (e) => {
            if (e.key === 'PrintScreen') {
                navigator.clipboard.writeText('');
                alert('Les captures d\'écran sont interdites dans cette zone sécurisée.');
            }
        });

        // Enregistrer les actions du super-admin
        function logUserAction(actionType, details, isWarning = 0) {
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('type', actionType);
            formData.append('details', details);
            formData.append('is_warning', isWarning);
            
            fetch('activity_logs.php', { method: 'POST', body: formData })
                .catch(err => console.error('Log error:', err));
        }

        // Wrapper pour les actions critiques
        function confirmPublish() {
            // Vérification du délai de 1h après la fin du scrutin
            // Check if votes are blocked first
            if (<?php echo ($enable_voting_status === '1') ? 'true' : 'false'; ?>) {
                alert('⚠️ Action Impossible : Veuillez d\'abord bloquer les votes via "Contrôle des votes" avant de publier les résultats.');
                return;
            }

            const now = new Date().getTime();
            const oneHourInMs = 3600 * 1000;
            
            if (now < (targetDate + oneHourInMs)) {
                const availableAt = new Date(targetDate + oneHourInMs).toLocaleTimeString();
                alert(`⚠️ Action Impossible : Par mesure de sécurité et de vérification des urnes, la publication n'est autorisée qu'une heure après la clôture du scrutin.\n\nDisponible à partir de : ${availableAt}`);
                return;
            }

            if (!confirm('⚠️ ATTENTION: Cela publiera les résultats de manière définitive.\nVoulez-vous continuer?')) return;
            if (!confirm('Êtes-vous absolutely certain? Cette action ne peut pas être annulée.')) return;
            
            logUserAction('PUBLISH_RESULTS', 'Tentative de publication des résultats électoraux', 1);
            
            fetch('process_publish.php', {method: 'POST'})
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        if (d.is_tie) {
                            logUserAction('PUBLISH_TIE', 'Égalité détectée - Nouveau tour activé', 1);
                            alert('⚖️ ' + d.message);
                        } else {
                            logUserAction('PUBLISH_SUCCESS', 'Résultats publiés avec succès', 1);
                            alert('✓ ' + d.message);
                        }
                        location.reload();
                    } else {
                        logUserAction('PUBLISH_FAILED', 'Échec de la publication: ' + (d.message || 'unknown'), 1);
                        alert('✗ Erreur: ' + (d.message || 'Unknown error'));
                    }
                });
        }

        function openDemandes() {
            logUserAction('VIEW_REQUESTS', 'Accès à la gestion des demandes d\'accès', 0);
            window.location.href = 'access_requests.php';
        }
        
        function openAdminsList() {
            logUserAction('VIEW_ADMINS', 'Accès à la liste des administrateurs', 0);
            window.location.href = 'admins_list.php';
        }
        
        function openVoteControl() {
            const isCurrentlyBlocked = <?php echo areVotesBlocked() ? 'true' : 'false'; ?>;
            const action = isCurrentlyBlocked ? 'DÉBLOQUER' : 'BLOQUER';
            
            if (!confirm(`⚠️ ATTENTION : Êtes-vous sûr de vouloir ${action} l'accès aux votes pour tous les étudiants ?`)) return;
            
            const formData = new FormData();
            formData.append('block', isCurrentlyBlocked ? '0' : '1');
            
            fetch('process_vote_control.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    alert(`✓ Les votes ont été ${isCurrentlyBlocked ? 'réactivés' : 'bloqués'} avec succès.`);
                    location.reload();
                } else {
                    alert('✗ Erreur : ' + (d.message || 'Échec de l\'opération'));
                }
            })
            .catch(err => alert('Erreur de connexion au serveur'));
        }

        function openConfiguration() {
            logUserAction('VIEW_CONFIG', 'Accès à la configuration du système', 0);
            window.location.href = 'super_edit_config.php';
        }
        
        function openAnnouncement() {
            logUserAction('VIEW_ANNOUNCEMENT', 'Accès à la rédaction d\'annonces', 0);
            document.getElementById('announcementModal').style.display = 'flex';
        }

        function deleteAnnouncementAction() {
            if(!confirm('Voulez-vous vraiment retirer l\'annonce actuellement diffusée sur la page des résultats ?')) return;
            
            const formData = new FormData();
            formData.append('action', 'delete');
            
            fetch('process_announcement.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert('✓ L\'annonce a été retirée avec succès !');
                    closeAnnouncement();
                    logUserAction('ANNOUNCEMENT_DELETED', 'Annonce retirée de la vue publique', 0);
                } else {
                    alert('✗ Erreur : ' + (data.message || 'Échec de suppression'));
                }
            })
            .catch(err => {
                console.error(err);
                alert('Erreur de connexion au serveur');
            });
        }

        function openArchives() {
            logUserAction('VIEW_ARCHIVES', 'Consultation des archives électorales', 0);
            document.getElementById('archivesModal').style.display = 'flex';
        }

        function closeArchives() {
            document.getElementById('archivesModal').style.display = 'none';
        }

        function closeAnnouncement() {
            document.getElementById('announcementModal').style.display = 'none';
        }

        document.getElementById('announcementForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('process_announcement.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert('✓ Annonce publiée avec succès !');
                    closeAnnouncement();
                    this.reset();
                    logUserAction('ANNOUNCEMENT_PUBLISHED', 'Message envoyé sur la page de statistiques', 0);
                } else {
                    alert('✗ Erreur : ' + (data.message || 'Échec de sauvegarde'));
                }
            })
            .catch(err => alert('Erreur de connexion au serveur'));
        });
        
        function openHistoryModal() {
            logUserAction('VIEW_HISTORY', 'Ouverture de l\'historique des actions', 0);
            const historyWindow = window.open('activity_history.php', 'historique', 'width=950,height=800,resizable=yes,scrollbars=yes');
            if (historyWindow && historyWindow.focus) {
                historyWindow.focus();
            }
        }
    </script>

    <!-- Afficher le message de bienvenue à la première visite -->
    <?php if ($is_first_visit): ?>
    <script>
        window.addEventListener('load', () => {
            // Rediriger vers la page de bienvenue
            setTimeout(() => {
                window.location.href = 'welcome.php';
            }, 1000);
        });
    </script>
    <?php endif; ?>

    <script src="../js/script.js"></script>
</body>
</html>
<?php
/**
 * Liste de tous les administrateurs approuvés
 * Accessible par le super-admin uniquement
 */

session_start();

// Vérifier l'authentification
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    header("Location: super_admin_login.php");
    exit;
}

require_once 'functions.php';

// Charger les administrateurs depuis la base de données MySQL
$approved_admins = getAdminsList();

// Compter par statut
$total_approved = count($approved_admins);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Administrateurs | Super-Admin</title>
    <link rel="stylesheet" href="style_super_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admins-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 40px;
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.2) 0%, rgba(141, 181, 66, 0.1) 100%);
            border-bottom: 1px solid rgba(141, 181, 66, 0.3);
        }

        .admins-header h1 {
            font-size: 1.8rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 0;
        }

        .admins-header h1 i {
            color: var(--accent-green);
        }

        .admins-container {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .admin-card {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.3) 0%, rgba(141, 181, 66, 0.1) 100%);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .admin-card:hover {
            border-color: rgba(141, 181, 66, 0.6);
            box-shadow: 0 8px 32px rgba(141, 181, 66, 0.15);
        }

        .admin-info {
            flex: 1;
        }

        .admin-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-green), var(--light-green));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-green);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .admin-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--accent-green);
        }

        .admin-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 12px;
        }

        .detail-item {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .detail-label {
            color: var(--accent-green);
            font-weight: 600;
            display: block;
            margin-bottom: 3px;
        }

        .admin-actions {
            display: flex;
            gap: 10px;
            flex-shrink: 0;
        }

        .action-btn {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-info {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
            border: 1px solid rgba(141, 181, 66, 0.4);
        }

        .btn-info:hover {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.8);
        }

        .btn-danger {
            background: rgba(220, 20, 20, 0.2);
            color: #ff6666;
            border: 1px solid rgba(220, 20, 20, 0.4);
        }

        .btn-danger:hover {
            background: rgba(220, 20, 20, 0.3);
            border-color: rgba(220, 20, 20, 0.8);
        }

        .status-badge {
            display: inline-block;
            background: rgba(141, 181, 66, 0.2);
            color: var(--light-green);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            border: 1px solid rgba(141, 181, 66, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 60px 40px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--accent-green);
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1rem;
        }

        .stats-banner {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.3) 0%, rgba(141, 181, 66, 0.1) 100%);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 15px;
            padding: 20px 40px;
            margin-bottom: 30px;
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent-green), var(--light-green));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-green);
            font-size: 1.4rem;
            font-weight: 700;
        }

        .stat-content strong {
            color: var(--light-green);
            font-size: 1.4rem;
            display: block;
        }

        .stat-content span {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .admins-container {
                padding: 20px;
            }

            .admin-card {
                flex-direction: column;
                align-items: flex-start;
            }

            .admin-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .admin-details {
                grid-template-columns: 1fr;
            }

            .stats-banner {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }
        }
    </style>
</head>
<body ondragstart="return false" oncopy="return false" oncut="return false" onpaste="return false">
    <div class="dashboard-container">
        
        <header class="dashboard-header">
            <div class="header-content">
                <div class="header-left">
                    <img src="../images/cei_log.jpeg" alt="CEI Logo" class="header-logo">
                    <div class="header-title">
                        <h1><i class="fas fa-users"></i> ADMINISTRATEURS</h1>
                        <p>Gestion des administrateurs approuvés</p>
                    </div>
                </div>
                <div class="header-right">
                    <a href="super_dashboard.php" class="btn-logout">
                        <i class="fas fa-arrow-left"></i> Retour dashboard
                    </a>
                </div>
            </div>
        </header>

        <div class="admins-header">
            <h1>
                <i class="fas fa-user-tie"></i>
                Liste des Administrateurs
            </h1>
        </div>

        <div class="admins-container">
            
            <!-- Statistiques -->
            <div class="stats-banner">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <strong><?php echo $total_approved; ?></strong>
                        <span>Administrateurs approuvés</span>
                    </div>
                </div>
            </div>

            <!-- Liste des admins -->
            <?php if (empty($approved_admins)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucun administrateur approuvé pour le moment</p>
                </div>
            <?php else: ?>
                <?php foreach ($approved_admins as $admin): ?>
                    <div class="admin-card">
                        <div class="admin-info">
                            <div class="admin-header">
                                <div class="admin-avatar">
                                    <?php echo strtoupper(substr($admin['full_name'], 0, 2)); ?>
                                </div>
                                <div>
                                    <div class="admin-name"><?php echo htmlspecialchars($admin['full_name']); ?></div>
                                    <span class="status-badge">
                                        <i class="fas fa-check-circle"></i> Approuvé
                                    </span>
                                </div>
                            </div>

                            <div class="admin-details">
                                <div class="detail-item">
                                    <span class="detail-label"><i class="fas fa-id-card"></i> Code Étudiant</span>
                                    <?php echo htmlspecialchars($admin['student_id']); ?>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label"><i class="fas fa-user-tag"></i> Rôle</span>
                                    <?php echo htmlspecialchars($admin['role']); ?>
                                </div>
                            </div>
                        </div>

                        <div class="admin-actions">
                            <button class="action-btn btn-info" onclick="alert('Admin ID: <?php echo $admin['id']; ?>')">
                                <i class="fas fa-eye"></i> Détails
                            </button>
                            <form action="process_delete_admin.php" method="POST" onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir retirer les droits d\'accès à cet administrateur ?');" style="display: inline;">
                                <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                                <button type="submit" class="action-btn btn-danger">
                                    <i class="fas fa-user-minus"></i> Retirer
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showAdminDetails(adminName) {
            alert('Détails complets pour: ' + adminName);
        }

        // Bloquer les actions de sécurité
        document.addEventListener('contextmenu', e => e.preventDefault());
        
        window.addEventListener('blur', () => {
            document.body.style.filter = 'blur(20px)';
        });
        window.addEventListener('focus', () => {
            document.body.style.filter = 'none';
        });
    </script>
</body>
</html>

<?php
/**
 * Gestion des demandes de code d'accès
 * Accessible par le super-admin uniquement
 */

session_start();

// Vérifier l'authentification
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    header("Location: super_admin_login.php");
    exit;
}

require_once 'functions.php';
require_once '../db_connect.php';

// Traiter les actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $request_id = $_POST['request_id'] ?? '';
    $access_code = $_POST['access_code'] ?? '';
    
    // Approuver une demande
    if ($action === 'approve' && !empty($request_id) && !empty($access_code)) {
        try {
            $pdo->beginTransaction();
            
            // 1. Mettre à jour la demande
            $stmt = $pdo->prepare("UPDATE access_requests SET status = 'approved', access_code = ?, reviewed_by = ?, reviewed_date = NOW() WHERE id = ?");
            $stmt->execute([$access_code, $_SESSION['user'] ?? 'Master-Admin', $request_id]);
            
            // 2. Récupérer les infos pour l'admin
            $stmt = $pdo->prepare("SELECT * FROM access_requests WHERE id = ?");
            $stmt->execute([$request_id]);
            $req = $stmt->fetch();
            
            if ($req) {
                // 3. Ajouter à la table admins pour permettre la connexion réelle
                $stmt_admin = $pdo->prepare("REPLACE INTO admins (nom, code_etudiant, code_acces, role) VALUES (?, ?, ?, 'admin')");
                $stmt_admin->execute([$req['full_name'], $req['student_id'], $access_code]);
                
                logAction($_SESSION['user'] ?? 'Admin', 'APPROVE_REQUEST', "Demande approuvée pour " . $req['full_name'], 1);
            }
            
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Demande approuvée']);
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Erreur DB: ' . $e->getMessage()]);
        }
        exit;
    }
    
    // Rejeter une demande
    if ($action === 'reject' && !empty($request_id)) {
        try {
            // Récupérer le nom pour le log
            $stmt_info = $pdo->prepare("SELECT full_name FROM access_requests WHERE id = ?");
            $stmt_info->execute([$request_id]);
            $req = $stmt_info->fetch();
            
            if ($req) {
                $stmt = $pdo->prepare("UPDATE access_requests SET status = 'rejected', reviewed_by = ?, reviewed_date = NOW() WHERE id = ?");
                $stmt->execute([$_SESSION['user'] ?? 'Master-Admin', $request_id]);
                
                // Log l'action
                logAction($_SESSION['user'] ?? 'Admin', 'REJECT_REQUEST', 
                    "Demande rejetée pour " . $req['full_name'], 1);
            }
            echo json_encode(['success' => true, 'message' => 'Demande rejetée']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
        exit;
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM access_requests ORDER BY timestamp DESC");
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $requests = [];
}

// Compter les demandes par statut
$pending_count = 0;
$approved_count = 0;
$rejected_count = 0;

foreach ($requests as $req) {
    if ($req['status'] === 'pending') $pending_count++;
    else if ($req['status'] === 'approved') $approved_count++;
    else if ($req['status'] === 'rejected') $rejected_count++;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de Code d'Accès | Super-Admin</title>
    <link rel="stylesheet" href="style_super_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .requests-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 0 40px;
        }

        .requests-header h1 {
            font-size: 1.8rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .requests-header h1 i {
            color: var(--accent-green);
        }

        .filters {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            padding: 10px 18px;
            border: 2px solid rgba(141, 181, 66, 0.4);
            background: rgba(141, 181, 66, 0.1);
            color: var(--accent-green);
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .filter-btn.active {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.8);
        }

        .filter-btn:hover {
            border-color: rgba(141, 181, 66, 0.8);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-left: 10px;
        }

        .badge-pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.4);
        }

        .badge-approved {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
            border: 1px solid rgba(141, 181, 66, 0.4);
        }

        .badge-rejected {
            background: rgba(220, 20, 20, 0.2);
            color: #ff6666;
            border: 1px solid rgba(220, 20, 20, 0.4);
        }

        .requests-container {
            padding: 0 40px;
            margin: 0 20px;
        }

        .request-card {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.3) 0%, rgba(141, 181, 66, 0.1) 100%);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .request-card:hover {
            border-color: rgba(141, 181, 66, 0.6);
            box-shadow: 0 8px 32px rgba(141, 181, 66, 0.15);
        }

        .request-card.rejected {
            border-color: rgba(220, 20, 20, 0.3);
            background: linear-gradient(135deg, rgba(220, 20, 20, 0.1) 0%, rgba(139, 0, 0, 0.05) 100%);
        }

        .request-card.rejected:hover {
            border-color: rgba(220, 20, 20, 0.6);
        }

        .request-info {
            flex: 1;
        }

        .request-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--accent-green);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .request-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .meta-item {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .meta-label {
            color: var(--accent-green);
            font-weight: 600;
            display: block;
            margin-bottom: 3px;
        }

        .request-reason {
            background: rgba(0, 0, 0, 0.2);
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 15px;
            border-left: 3px solid var(--accent-green);
        }

        .request-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 220px;
        }

        .status-badge {
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .status-badge.pending {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.4);
        }

        .status-badge.approved {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
            border: 1px solid rgba(141, 181, 66, 0.4);
        }

        .status-badge.rejected {
            background: rgba(220, 20, 20, 0.2);
            color: #ff6666;
            border: 1px solid rgba(220, 20, 20, 0.4);
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-approve {
            background: linear-gradient(to right, var(--accent-green), var(--light-green));
            color: var(--primary-green);
        }

        .btn-approve:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(141, 181, 66, 0.3);
        }

        .btn-reject {
            background: rgba(220, 20, 20, 0.2);
            color: #ff6666;
            border: 1px solid rgba(220, 20, 20, 0.4);
        }

        .btn-reject:hover {
            background: rgba(220, 20, 20, 0.3);
        }

        .btn-disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-disabled:hover {
            transform: none;
            box-shadow: none;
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

        .approval-form {
            display: none;
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .approval-form.show {
            display: block;
        }

        .approval-form input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid rgba(141, 181, 66, 0.4);
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 6px;
            margin-bottom: 10px;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .approval-form input::placeholder {
            color: rgba(255, 255, 255, 0.5);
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
                        <h1><i class="fas fa-bell"></i> DEMANDES DE CODE</h1>
                        <p>Gérer les demandes d'accès</p>
                    </div>
                </div>
                <div class="header-right">
                    <a href="super_dashboard.php" class="btn-logout">
                        <i class="fas fa-arrow-left"></i> Retour dashboard
                    </a>
                </div>
            </div>
        </header>

        <div class="requests-header">
            <h1>
                <i class="fas fa-envelope-open"></i>
                Demandes d'accès
                <span class="badge badge-pending"><?php echo $pending_count; ?> en attente</span>
            </h1>
            <div class="filters">
                <button class="filter-btn active" onclick="filterRequests('all')">
                    Tous (<?php echo count($requests); ?>)
                </button>
                <button class="filter-btn" onclick="filterRequests('pending')">
                    En attente (<?php echo $pending_count; ?>)
                </button>
                <button class="filter-btn" onclick="filterRequests('approved')">
                    Approuvées (<?php echo $approved_count; ?>)
                </button>
                <button class="filter-btn" onclick="filterRequests('rejected')">
                    Rejetées (<?php echo $rejected_count; ?>)
                </button>
            </div>
        </div>

        <div class="requests-container">
            <?php if (empty($requests)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucune demande de code d'accès</p>
                </div>
            <?php else: ?>
                <?php foreach ($requests as $req): ?>
                    <div class="request-card <?php echo $req['status']; ?>" data-status="<?php echo $req['status']; ?>">
                        <div class="request-info">
                            <div class="request-title">
                                <i class="fas fa-<?php echo $req['status'] === 'pending' ? 'hourglass-half' : ($req['status'] === 'approved' ? 'check-circle' : 'times-circle'); ?>"></i>
                                <?php echo htmlspecialchars($req['full_name']); ?>
                            </div>
                            
                            <div class="request-meta">
                                <div class="meta-item">
                                    <span class="meta-label"><i class="fas fa-envelope"></i> Email</span>
                                    <?php echo htmlspecialchars($req['email']); ?>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label"><i class="fas fa-id-card"></i> Étudiant</span>
                                    <?php echo htmlspecialchars($req['student_id']); ?>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label"><i class="fas fa-phone"></i> Téléphone</span>
                                    <?php echo htmlspecialchars($req['phone']); ?>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label"><i class="fas fa-calendar"></i> Demandée le</span>
                                    <?php echo date('d/m/Y H:i', strtotime($req['timestamp'])); ?>
                                </div>
                            </div>

                            <div class="request-reason">
                                <strong>Raison:</strong> <?php echo htmlspecialchars($req['reason']); ?>
                            </div>

                            <?php if ($req['status'] !== 'pending'): ?>
                                <div style="margin-top: 15px; padding: 10px; background: rgba(0, 0, 0, 0.2); border-radius: 8px; font-size: 0.8rem; color: var(--text-light);">
                                    <strong>Examiné par:</strong> <?php echo htmlspecialchars($req['reviewed_by']); ?> le <?php echo date('d/m/Y H:i', strtotime($req['reviewed_date'])); ?>
                                    <?php if ($req['status'] === 'approved'): ?>
                                        <br><strong>Code généré:</strong> <span style="color: var(--light-green); font-family: monospace; font-weight: bold; letter-spacing: 1px;"><?php echo htmlspecialchars($req['access_code']); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="request-actions">
                            <div class="status-badge <?php echo $req['status']; ?>">
                                <?php echo $req['status'] === 'pending' ? 'EN ATTENTE' : ($req['status'] === 'approved' ? 'APPROUVÉE' : 'REJETÉE'); ?>
                            </div>

                            <?php if ($req['status'] === 'pending'): ?>
                                <button class="action-btn btn-approve" onclick="toggleApprovalForm('<?php echo $req['id']; ?>')">
                                    <i class="fas fa-check"></i> Approuver
                                </button>
                                <div class="approval-form" id="form-<?php echo $req['id']; ?>">
                                    <input type="text" placeholder="Entrez le code d'accès" id="code-<?php echo $req['id']; ?>" maxlength="20">
                                    <button class="action-btn btn-approve" style="width: 100%;" onclick="approveRequest('<?php echo $req['id']; ?>')">
                                        <i class="fas fa-save"></i> Confirmer
                                    </button>
                                </div>
                                <button class="action-btn btn-reject" onclick="rejectRequest('<?php echo $req['id']; ?>')">
                                    <i class="fas fa-ban"></i> Rejeter
                                </button>
                            <?php else: ?>
                                <button class="action-btn btn-disabled" style="opacity: 0.5; cursor: not-allowed;">
                                    <i class="fas fa-lock"></i> <?php echo ucfirst($req['status']); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function filterRequests(status) {
            const cards = document.querySelectorAll('.request-card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function toggleApprovalForm(requestId) {
            const form = document.getElementById(`form-${requestId}`);
            form.classList.toggle('show');
            if (form.classList.contains('show')) {
                document.getElementById(`code-${requestId}`).focus();
            }
        }

        function approveRequest(requestId) {
            const accessCode = document.getElementById(`code-${requestId}`).value.trim();
            
            if (!accessCode) {
                alert('Veuillez entrer un code d\'accès');
                return;
            }

            if (accessCode.length < 6) {
                alert('Le code doit contenir au moins 6 caractères');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'approve');
            formData.append('request_id', requestId);
            formData.append('access_code', accessCode);

            fetch('access_requests.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        alert('✓ Demande approuvée !');
                        location.reload();
                    } else {
                        alert('✗ Erreur: ' + (d.message || 'Unknown error'));
                    }
                })
                .catch(err => {
                    console.error('Erreur:', err);
                    alert('Erreur lors de la sauvegarde');
                });
        }

        function rejectRequest(requestId) {
            if (!confirm('Êtes-vous sûr de vouloir rejeter cette demande?')) return;

            const formData = new FormData();
            formData.append('action', 'reject');
            formData.append('request_id', requestId);

            fetch('access_requests.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        alert('✓ Demande rejetée');
                        location.reload();
                    } else {
                        alert('✗ Erreur: ' + (d.message || 'Unknown error'));
                    }
                })
                .catch(err => {
                    console.error('Erreur:', err);
                    alert('Erreur lors de la sauvegarde');
                });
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

<?php
session_start();
require_once '../db_connect.php';
require_once '../sup-admin/functions.php'; // Pour logAction et getVotersList

// Vérifier l'autorisation d'édition
if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
    header('Location: ../sup-admin/edit_auth.php');
    exit;
}

$message = '';
$error = '';

// Gérer la suppression d'un votant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_voter') {
    $voter_id = isset($_POST['voter_id']) ? (int)$_POST['voter_id'] : 0;
    if ($voter_id > 0) {
        $result = deleteVoter($voter_id);
        if ($result['success']) {
            $message = $result['message'];
        } else {
            $error = $result['message'];
        }
    } else {
        $error = "ID de votant invalide.";
    }
}

// Récupérer la liste des votants
$voters = getVotersList();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Votants | Mode Édition</title>
    <link rel="stylesheet" href="../sup-admin/style_super_dash.css"> <!-- Réutiliser le style du dashboard admin -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Styles spécifiques pour cette page */
        .edit-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .edit-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        .edit-title {
            color: var(--light-green);
            font-size: 1.8rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(141, 181, 66, 0.2);
            padding-bottom: 15px;
        }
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

        .voters-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .voters-table th, .voters-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(141, 181, 66, 0.2);
            color: white;
        }
        .voters-table th {
            background: rgba(141, 181, 66, 0.1);
            color: var(--accent-green);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .voters-table tbody tr:hover {
            background: rgba(141, 181, 66, 0.05);
        }
        .voters-table td .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-badge.voted {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }
        .status-badge.not-voted {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }
        .btn-delete {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-delete:hover {
            background: #dc3545;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            color: rgba(255,255,255,0.7);
        }
        .empty-state i {
            font-size: 3rem;
            color: var(--accent-green);
            margin-bottom: 15px;
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <div style="margin-bottom: 20px;">
            <a href="../sup-admin/super_admin_login.php" style="color: var(--accent-green); text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Retour au Super-Admin Login
            </a>
        </div>

        <div class="edit-card">
            <h1 class="edit-title"><i class="fas fa-users-cog"></i> Gestion des Votants</h1>

            <?php if ($message): ?>
                <div class="alert message"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (empty($voters)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>Aucun votant enregistré pour le moment.</p>
                </div>
            <?php else: ?>
                <table class="voters-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code Étudiant</th>
                            <th>Nom & Prénom</th>
                            <th>Niveau</th>
                            <th>Statut Vote</th>
                            <th>Date Vote</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($voters as $voter): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($voter['id']); ?></td>
                                <td><?php echo htmlspecialchars($voter['code_etudiant']); ?></td>
                                <td><?php echo htmlspecialchars($voter['nom_prenom']); ?></td>
                                <td><?php echo htmlspecialchars($voter['niveau']); ?></td>
                                <td>
                                    <?php if ($voter['a_vote']): ?>
                                        <span class="status-badge voted"><i class="fas fa-check-circle"></i> Voté</span>
                                    <?php else: ?>
                                        <span class="status-badge not-voted"><i class="fas fa-hourglass-half"></i> En attente</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $voter['date_vote'] ? htmlspecialchars(date('d/m/Y H:i', strtotime($voter['date_vote']))) : 'N/A'; ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce votant ? Cette action est irréversible.');">
                                        <input type="hidden" name="action" value="delete_voter">
                                        <input type="hidden" name="voter_id" value="<?php echo htmlspecialchars($voter['id']); ?>">
                                        <button type="submit" class="btn-delete"><i class="fas fa-trash-alt"></i> Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
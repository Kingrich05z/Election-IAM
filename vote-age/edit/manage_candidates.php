<?php
session_start();
require_once '../db_connect.php';
require_once '../sup-admin/functions.php'; // Pour logAction et getCandidatesList

// Vérifier l'autorisation d'édition
if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
    header('Location: ../sup-admin/edit_auth.php');
    exit;
}

$message = '';
$error = '';

// Gérer la suppression d'un candidat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_candidate') {
    $candidate_id = isset($_POST['candidate_id']) ? (int)$_POST['candidate_id'] : 0;
    if ($candidate_id > 0) {
        $result = deleteCandidate($candidate_id);
        if ($result['success']) {
            $message = $result['message'];
        } else {
            $error = $result['message'];
        }
    } else {
        $error = "ID de candidat invalide.";
    }
}

// Récupérer la liste des candidats
$candidates = getCandidatesList();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Candidats | Mode Édition</title>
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

        .candidates-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .candidates-table th, .candidates-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(141, 181, 66, 0.2);
            color: white;
        }
        .candidates-table th {
            background: rgba(141, 181, 66, 0.1);
            color: var(--accent-green);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .candidates-table tbody tr:hover {
            background: rgba(141, 181, 66, 0.05);
        }
        .candidates-table td .candidate-logo-small {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            padding: 5px;
            vertical-align: middle;
        }
        .candidates-table td .color-box {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 5px;
            border: 1px solid rgba(255,255,255,0.2);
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
            <a href="page_dedit.php" style="color: var(--accent-green); text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Retour à la gestion des données
            </a>
        </div>

        <div class="edit-card">
            <h1 class="edit-title"><i class="fas fa-users-line"></i> Gestion des Candidats</h1>

            <?php if ($message): ?>
                <div class="alert message"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (empty($candidates)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <p>Aucun candidat enregistré pour le moment.</p>
                </div>
            <?php else: ?>
                <table class="candidates-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Nom Candidat</th>
                            <th>Parti</th>
                            <th>Couleur</th>
                            <th>Votes</th>
                            <th>Programme</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($candidates as $candidate): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($candidate['id']); ?></td>
                                <td>
                                    <?php 
                                    $logo_path = $candidate['logo'];
                                    // Correction du chemin pour le sous-dossier edit/
                                    if (strpos($logo_path, '../../') === 0) {
                                        $logo_path = str_replace('../../', '../', $logo_path);
                                    } elseif (!empty($logo_path) && strpos($logo_path, 'uploads/') === 0) {
                                        $logo_path = '../' . $logo_path;
                                    }
                                    if (!empty($logo_path) && file_exists(__DIR__ . '/../' . str_replace('../', '', $logo_path))): ?>
                                        <img src="<?php echo htmlspecialchars($logo_path); ?>" alt="Logo" class="candidate-logo-small">
                                    <?php else: ?>
                                        <i class="fas fa-image" style="font-size: 2rem; color: rgba(255,255,255,0.5);"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($candidate['nom_candidat']); ?></td>
                                <td><?php echo htmlspecialchars($candidate['nom_parti']); ?></td>
                                <td><span class="color-box" style="background-color: <?php echo htmlspecialchars($candidate['couleur']); ?>"></span> <?php echo htmlspecialchars($candidate['couleur']); ?></td>
                                <td><?php echo htmlspecialchars($candidate['votes']); ?></td>
                                <td>
                                    <?php 
                                    $programme_path = $candidate['programme'];
                                    // Correction du chemin pour le sous-dossier edit/
                                    if (strpos($programme_path, '../../') === 0) {
                                        $programme_path = str_replace('../../', '../', $programme_path);
                                    } elseif (!empty($programme_path) && strpos($programme_path, 'uploads/') === 0) {
                                        $programme_path = '../' . $programme_path;
                                    }
                                    if (!empty($programme_path) && file_exists(__DIR__ . '/../' . str_replace('../', '', $programme_path))): ?>
                                        <a href="<?php echo htmlspecialchars($programme_path); ?>" target="_blank" style="color: var(--accent-green);"><i class="fas fa-file-pdf"></i> Voir</a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce candidat ? Cela effacera aussi ses votes. Cette action est irréversible.');">
                                        <input type="hidden" name="action" value="delete_candidate">
                                        <input type="hidden" name="candidate_id" value="<?php echo htmlspecialchars($candidate['id']); ?>">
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
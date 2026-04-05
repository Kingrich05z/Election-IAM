<?php
/**
 * Suppression de votant
 * Reçoit le code étudiant à supprimer
 */

session_start();
require_once '../../db_connect.php';

// Vérifier l'accès édition
if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
    header("Location: ../edit_auth.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: supprimer-votant.php");
    exit();
}

// Récupérer le code à supprimer
$code_to_delete = isset($_POST['code_to_delete']) ? htmlspecialchars(trim($_POST['code_to_delete']), ENT_QUOTES, 'UTF-8') : '';

if (empty($code_to_delete)) {
    header("Location: supprimer-votant.php?error=empty_code");
    exit();
}

// Exécution de la suppression en base de données
try {
    // On récupère d'abord le nom pour le message de succès
    $stmt_info = $pdo->prepare("SELECT nom_prenom FROM votants WHERE LOWER(code_etudiant) = LOWER(?)");
    $stmt_info->execute([$code_to_delete]);
    $voter = $stmt_info->fetch();

    if ($voter) {
        $stmt_del = $pdo->prepare("DELETE FROM votants WHERE LOWER(code_etudiant) = LOWER(?)");
        $stmt_del->execute([$code_to_delete]);

        // Log l'action
        $log_dir = dirname(__FILE__) . '/../../sup-admin/.logs';
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        $log_file = $log_dir . '/activity.json';
        $logs = [];
        if (file_exists($log_file)) {
            $logs = json_decode(file_get_contents($log_file), true) ?? [];
        }
        
        $logs[] = [
            'timestamp' => date('Y-m-d H:i:s'),
            'action' => 'DELETE_VOTER',
            'description' => "Suppression du votant: " . $voter['nom_prenom'] . " ($code_to_delete)",
            'user_id' => 'edit-user',
            'details' => 'Via gestion des données'
        ];
        
        // Limiter l'historique à 1000 entrées
        if (count($logs) > 1000) {
            $logs = array_slice($logs, -1000);
        }
        
        file_put_contents($log_file, json_encode($logs, JSON_PRETTY_PRINT));
        
        header("Location: supprimer-votant.php?success=1&nom=" . urlencode($voter['nom_prenom']));
        exit();
    } else {
        header("Location: supprimer-votant.php?error=not_found&code=$code_to_delete");
        exit();
    }
} catch (PDOException $e) {
    header("Location: supprimer-votant.php?error=save_failed");
    exit();
}
?>

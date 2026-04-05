<?php
/**
 * Historique des actions en temps réel
 * Endpoint AJAX pour récupérer les logs des administrateurs
 */

header('Content-Type: application/json');
session_start();

// Vérification de sécurité
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}

// Fichier de logs
$logs_file = __DIR__ . '/.logs/activity.json';
$logs_dir = __DIR__ . '/.logs';

// Créer le répertoire s'il n'existe pas
if (!is_dir($logs_dir)) {
    mkdir($logs_dir, 0755, true);
}

// Traiter les demandes
$action = $_REQUEST['action'] ?? 'get';

if ($action === 'get') {
    // Récupérer les logs
    $limit = intval($_REQUEST['limit'] ?? 50);
    $logs = [];
    
    if (file_exists($logs_file)) {
        $content = file_get_contents($logs_file);
        $all_logs = json_decode($content, true) ?? [];
        
        // Trier par timestamp descendant et limiter
        usort($all_logs, function($a, $b) {
            return strtotime($b['timestamp']) - strtotime($a['timestamp']);
        });
        
        $logs = array_slice($all_logs, 0, $limit);
    }
    
    echo json_encode([
        'success' => true,
        'logs' => $logs,
        'count' => count($logs)
    ]);
    exit;
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ajouter une action au log
    $type = $_POST['type'] ?? 'UNKNOWN';
    $details = $_POST['details'] ?? '';
    $is_warning = intval($_POST['is_warning'] ?? 0);
    
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'admin' => $_SESSION['user'] ?? 'System',
        'type' => $type,
        'details' => $details,
        'is_warning' => $is_warning
    ];
    
    $logs = [];
    if (file_exists($logs_file)) {
        $content = file_get_contents($logs_file);
        $logs = json_decode($content, true) ?? [];
    }
    
    array_unshift($logs, $log_entry);
    
    // Limiter à 1000 entrées
    $logs = array_slice($logs, 0, 1000);
    
    file_put_contents($logs_file, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    echo json_encode(['success' => true, 'message' => 'Action enregistrée']);
    exit;
}

if ($action === 'clear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier les permissions
    if ($_SESSION['user'] !== 'Master-Admin') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Vous n\'avez pas la permission']);
        exit;
    }
    
    if (file_exists($logs_file)) {
        unlink($logs_file);
    }
    
    echo json_encode(['success' => true, 'message' => 'Historique effacé']);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
?>

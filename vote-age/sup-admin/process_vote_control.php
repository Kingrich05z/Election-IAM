<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}

require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On reçoit 'block' : '1' pour bloquer, '0' pour débloquer
    $shouldBlock = isset($_POST['block']) && $_POST['block'] === '1';
    
    if (toggleVoteBlock($shouldBlock)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour de la configuration']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Requête invalide']);
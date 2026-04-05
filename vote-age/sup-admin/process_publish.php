<?php
/**
 * Traitement de la publication des résultats
 * Endpoint AJAX pour publier les résultats de manière sécurisée
 */

header('Content-Type: application/json');

session_start();

// Vérification de sécurité
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Vérification de l'authentification
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}

// Inclusion des fonctions
require_once 'functions.php';

// Traiter la publication
$result = publishResults();

// Répondre avec le résultat
http_response_code($result['success'] ? 200 : 400);
echo json_encode($result);
exit;
?>

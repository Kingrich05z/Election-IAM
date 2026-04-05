<?php
session_start();
require_once '../db_connect.php';
require_once 'functions.php';

// Assurez-vous que seul le super-admin peut accéder à ce script
secureSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'publish_results':
            $result = publishResults(); // Appelle la fonction de functions.php
            echo json_encode($result);
            break;
        case 'reset_election':
            $result = resetElection();
            echo json_encode($result);
            break;
        // Ajoutez d'autres actions spécifiques ici si nécessaire
        default:
            echo json_encode(['success' => false, 'message' => 'Action inconnue.']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête invalide.']);
}
exit;
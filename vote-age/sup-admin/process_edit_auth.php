<?php
session_start();
require_once '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: edit_auth.php');
    exit;
}

$input_code = isset($_POST['auth_code']) ? trim($_POST['auth_code']) : '';

// Charger le code depuis la configuration réelle (DB)
$stmt = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'edit_page_code'");
$stmt->execute();
$res = $stmt->fetch();
$stored_code = $res ? $res['config_value'] : 'SET2026';

// Vérification
if ($input_code === $stored_code) {
    // On marque la session comme autorisée pour l'édition
    $_SESSION['edit_authorized'] = true;
    // Redirection vers votre page de gestion des candidats/votants
    header('Location: ../edit/manage_voters.php'); // Redirection vers la nouvelle page de gestion des votants
    exit;
} else {
    // Retour avec erreur
    header('Location: edit_auth.php?error=1');
    exit;
}
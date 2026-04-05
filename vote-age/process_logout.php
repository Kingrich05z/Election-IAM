<?php
session_start();
require_once 'db_connect.php';
require_once 'sup-admin/functions.php';

// Log logout activity
if (isset($_SESSION['electeur_id'])) {
    logAction($_SESSION['nom_prenom'] ?? 'Inconnu', 'VOTER_LOGOUT', "Électeur déconnecté");
}

// Destroy session
session_destroy();

// Redirect to login page
header('Location: connexion.php');
exit;
?>

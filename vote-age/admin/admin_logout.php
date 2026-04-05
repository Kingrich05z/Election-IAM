<?php
session_start();

// Log la déconnexion avant de détruire la session
if (isset($_SESSION['admin_nom'])) {
    require_once '../sup-admin/functions.php';
    logAction($_SESSION['admin_nom'], 'ADMIN_LOGOUT', 'Déconnexion de l\'administrateur', 0);
}

// Détruire la session
session_destroy();

// Rediriger vers la page de login
header("Location: admin_login.php?logout=1");
exit();
?>
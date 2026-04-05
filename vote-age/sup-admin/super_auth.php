<?php
session_start();

// Vérifier le logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: super_admin_login.php?message=logged_out");
    exit;
}

// Clé super-admin sécurisée
$super_secret_key = "5641881"; // CHANGEZ CETTE CLÉ PAR UNE CLÉ TRÈS ROBUSTE EN PROD

// Traiter la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_key = isset($_POST['super_key']) ? trim($_POST['super_key']) : '';

    // Vérification de la clé
    if ($input_key === $super_secret_key) {
        // Authentification réussie
        session_regenerate_id(true);
        $_SESSION['role'] = 'super-admin';
        $_SESSION['user'] = 'Master-Admin'; // Nom générique pour sécurité
        $_SESSION['super_admin_logged_in'] = true; // Ajout de cette ligne
        $_SESSION['login_time'] = time();
        
        // Headers de sécurité
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('X-XSS-Protection: 1; mode=block');
        
        // Redirection vers le dashboard
        header("Location: super_dashboard.php");
        exit;
    } else {
        // Authentification échouée
        session_destroy();
        header("Location: super_admin_login.php?error=access_denied");
        exit;
    }
}

// Si aucun POST reçu, rediriger vers le login
header("Location: super_admin_login.php");
exit;
?>
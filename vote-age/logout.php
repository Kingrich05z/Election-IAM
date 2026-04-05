<?php
// Initialisation de la session pour pouvoir la manipuler
session_start();

// 1. Suppression de toutes les variables de session
// Cela efface l'ID de l'étudiant, son nom, etc.
$_SESSION = array();

// 2. Destruction du cookie de session dans le navigateur
// C'est une sécurité supplémentaire pour invalider totalement l'accès
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destruction finale de la session sur le serveur
session_destroy();

// 4. Redirection vers la page d'accueil (index.php)
// L'étudiant se retrouve sur la page avec le bouton "JE VEUX VOTER"
header("Location: index.php");
exit;
?>
<?php
// db_connect.php - Connexion centralisée à la base de données

// Définir le fuseau horaire sur Dakar, Sénégal
date_default_timezone_set('Africa/Dakar');

// Configuration de la session (doit être configurée avant le démarrage de la session)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    // ini_set('session.cookie_secure', 1); // Activez ceci une fois que vous avez un certificat SSL (HTTPS)
}

$host = "mysql-richbox.alwaysdata.net"; 
$user = "richbox_p";      
$pass = "Ibrahima05";          
$dbname = "richbox_election-iam";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Optionnel: Synchroniser également le fuseau horaire de MySQL (Dakar est à UTC+0)
    $pdo->exec("SET time_zone = '+00:00'");
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
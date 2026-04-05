<?php
session_start();
require_once '../db_connect.php';
require_once '../sup-admin/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_code = isset($_POST['student_code']) ? trim($_POST['student_code']) : '';
    $access_code = isset($_POST['access_code']) ? trim($_POST['access_code']) : '';

    try {
        // Vérification dans la table admins
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE LOWER(code_etudiant) = LOWER(?) AND code_acces = ?");
        $stmt->execute([$student_code, $access_code]);
        $admin = $stmt->fetch();

        if ($admin) {
            $admin_name = $admin['nom'];
        // Authentification réussie - créer la session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nom'] = $admin['nom'];
            $_SESSION['student_code'] = $student_code;
            $_SESSION['role'] = 'admin';
            $_SESSION['login_time'] = date('Y-m-d H:i:s');

            // Log de connexion via la fonction système
            logAction($admin_name, 'ADMIN_LOGIN', "Connexion réussie de l'administrateur " . $admin_name, 0);

            // Redirection vers le tableau de bord
            header("Location: dashboard_admin.php");
            exit();
        } else {
            header("Location: admin_login.php?error=1");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: admin_login.php?error=db");
        exit();
    }
} else {
// Si pas POST, rediriger vers login
header("Location: admin_login.php");
exit();
}
?>
<?php
/**
 * Authentification pour accès édition
 * Valide le code d'accès depuis la configuration système
 */

session_start();
require_once '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_code = isset($_POST['auth_code']) ? trim($_POST['auth_code']) : '';

    // Charger le code depuis la Database
    $stmt = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'edit_page_code'");
    $stmt->execute();
    $res = $stmt->fetch();
    $edit_access_code = $res ? $res['config_value'] : 'SET2026';

    if ($entered_code === $edit_access_code && !empty($entered_code)) {
        $_SESSION['edit_authorized'] = true;
        $_SESSION['edit_time'] = date('Y-m-d H:i:s');
        header('Location: page_dedit.php');
        exit();
    } else {
        header('Location: edit_auth.php?error=wrong_code');
        exit();
    }
}
?>
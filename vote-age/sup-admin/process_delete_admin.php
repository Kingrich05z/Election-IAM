<?php
session_start();
require_once 'functions.php';

// Sécurité : seul le super-admin peut supprimer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    header("Location: super_admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_id'])) {
    $admin_id = intval($_POST['admin_id']);

    if (deleteAdmin($admin_id)) {
        // Rediriger avec un message de succès
        header("Location: admins_list.php?success=deleted");
    } else {
        header("Location: admins_list.php?error=failed");
    }
    exit();
}

// Si accès direct sans POST
header("Location: admins_list.php");
exit();
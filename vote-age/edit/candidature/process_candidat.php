<?php
/**
 * Traitement de l'ajout de candidat
 * Reçoit les données du formulaire ajout-de-candidat.php
 */

session_start();
require_once '../../db_connect.php';

// Vérifier l'accès édition
if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
    header("Location: ../edit_auth.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ajout-de-candidat.php");
    exit();
}

// Validation des données
$nom_parti = isset($_POST['nom_parti']) ? htmlspecialchars(trim($_POST['nom_parti']), ENT_QUOTES, 'UTF-8') : '';
$nom_candidat = isset($_POST['nom_candidat']) ? htmlspecialchars(trim($_POST['nom_candidat']), ENT_QUOTES, 'UTF-8') : '';
$couleur_parti = isset($_POST['couleur_parti']) ? htmlspecialchars(trim($_POST['couleur_parti']), ENT_QUOTES, 'UTF-8') : '#1a5c2e';
$biographie = isset($_POST['biographie']) ? htmlspecialchars(trim($_POST['biographie']), ENT_QUOTES, 'UTF-8') : '';

// Validation basique
$errors = [];

if (empty($nom_parti)) {
    $errors[] = "Le nom du parti est obligatoire";
}

if (empty($nom_candidat)) {
    $errors[] = "Le nom du candidat est obligatoire";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: ajout-de-candidat.php?error=validation");
    exit();
}

// Créer un répertoire de stockage si nécessaire
$upload_dir = dirname(__FILE__) . '/../../uploads/candidats';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Traiter l'upload du logo
$logo_path = '';
if (isset($_FILES['logo_parti']) && $_FILES['logo_parti']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_info = finfo_open(FILEINFO_MIME_TYPE);
    $file_mime = finfo_file($file_info, $_FILES['logo_parti']['tmp_name']);
    finfo_close($file_info);

    if (in_array($file_mime, $allowed)) {
        $filename = uniqid('logo_') . '_' . basename($_FILES['logo_parti']['name']);
        $target = $upload_dir . '/' . $filename;
        
        if (move_uploaded_file($_FILES['logo_parti']['tmp_name'], $target)) {
            $logo_path = 'uploads/candidats/' . $filename;
        }
    }
}

// Traiter l'upload du PDF
$programme_path = '';
if (isset($_FILES['programme']) && $_FILES['programme']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['programme']['type'] === 'application/pdf') {
        $filename = uniqid('programme_') . '_' . basename($_FILES['programme']['name']);
        $target = $upload_dir . '/' . $filename;
        
        if (move_uploaded_file($_FILES['programme']['tmp_name'], $target)) {
            $programme_path = 'uploads/candidats/' . $filename;
        }
    }
}

// Sauvegarde dans la base de données MySQL
try {
    $sql = "INSERT INTO candidats (nom_candidat, nom_parti, biographie, logo, programme, couleur, votes) 
            VALUES (?, ?, ?, ?, ?, ?, 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom_candidat, $nom_parti, $biographie, $logo_path, $programme_path, $couleur_parti]);

    // Redirection avec message de succès
    header("Location: ajout-de-candidat.php?success=1&nombre=1");
    exit();
} catch (PDOException $e) {
    // En cas d'erreur, on redirige avec le message d'erreur pour debugger
    header("Location: ajout-de-candidat.php?error=save_failed&details=" . urlencode($e->getMessage()));
    exit();
}
?>

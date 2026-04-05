<?php
/**
 * Traitement de l'ajout de votant
 * Reçoit les données du formulaire ajout-votant.php
 */

session_start();
require_once '../../db_connect.php';
require_once '../../sup-admin/functions.php';

// Vérifier l'accès édition
if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
    header("Location: ../edit_auth.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ajout-votant.php");
    exit();
}

// Validation des données
$nom_prenom = isset($_POST['nom_prenom']) ? htmlspecialchars(trim($_POST['nom_prenom']), ENT_QUOTES, 'UTF-8') : '';
$code_etudiant = isset($_POST['code_etudiant']) ? htmlspecialchars(trim($_POST['code_etudiant']), ENT_QUOTES, 'UTF-8') : '';
$niveau = isset($_POST['niveau']) ? htmlspecialchars(trim($_POST['niveau']), ENT_QUOTES, 'UTF-8') : '';

// Validation basique
$errors = [];

if (empty($nom_prenom) || strlen($nom_prenom) < 3) {
    $errors[] = "Le nom et prénom sont obligatoires (minimum 3 caractères)";
}

if (empty($code_etudiant) || strlen($code_etudiant) < 3) {
    $errors[] = "Le code étudiant est obligatoire";
}

if (empty($niveau) || !in_array($niveau, ['Licence', 'Master'])) {
    $errors[] = "Le niveau d'études est invalide";
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: ajout-votant.php?error=validation");
    exit();
}

try {
    // Vérifier les doublons en base de données
    $stmt_check = $pdo->prepare("SELECT id FROM votants WHERE LOWER(code_etudiant) = LOWER(?)");
    $stmt_check->execute([$code_etudiant]);
    if ($stmt_check->fetch()) {
        $_SESSION['error_duplicate'] = "Ce code étudiant existe déjà!";
        header("Location: ajout-votant.php?error=duplicate");
        exit();
    }

    // Insertion MySQL
    $sql = "INSERT INTO votants (nom_prenom, code_etudiant, niveau, a_vote) VALUES (?, ?, ?, 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom_prenom, $code_etudiant, $niveau]);

    // Log l'action via la fonction centralisée
    logAction($_SESSION['user'] ?? 'Edit-User', 'ADD_VOTER', "Ajout du votant: $nom_prenom ($code_etudiant - $niveau)", 0);
    
    // Redirection avec succès
    header("Location: ajout-votant.php?success=1&nom=$nom_prenom");
    exit();
} catch (PDOException $e) {
    $_SESSION['error_save'] = "Erreur lors de la sauvegarde du votant";
    header("Location: ajout-votant.php?error=save_failed");
    exit();
}
?>

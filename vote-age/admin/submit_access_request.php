<?php
/**
 * Traitement des demandes de code d'accès
 * Stocke les demandes en JSON (à migrer vers MySQL)
 */

session_start();
require_once '../db_connect.php';

// Valider la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: request_access.php");
    exit;
}

// Valider les données
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

// Valider les champs requis
if (empty($full_name) || empty($email) || empty($student_id) || empty($phone) || empty($reason)) {
    header("Location: request_access.php?error=missing_fields");
    exit;
}

// Valider l'email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: request_access.php?error=invalid_email");
    exit;
}

// Valider la longueur de la raison
if (strlen($reason) < 10) {
    header("Location: request_access.php?error=reason_too_short");
    exit;
}

// Vérifier si l'étudiant a déjà une demande en attente
try {
    // RÈGLE : Si l'utilisateur a déjà voté, il ne peut pas devenir admin
    $stmt_vote = $pdo->prepare("SELECT a_vote FROM votants WHERE LOWER(code_etudiant) = LOWER(?)");
    $stmt_vote->execute([$student_id]);
    $voter_info = $stmt_vote->fetch();
    if ($voter_info && $voter_info['a_vote']) {
        header("Location: request_access.php?error=already_voted_request_denied");
        exit;
    }

    $stmt_check = $pdo->prepare("SELECT id FROM access_requests WHERE email = ? AND status = 'pending'");
    $stmt_check->execute([$email]);
    if ($stmt_check->fetch()) {
        header("Location: request_access.php?error=duplicate_request");
        exit;
    }

    // Insérer la demande dans MySQL
    $sql = "INSERT INTO access_requests (full_name, email, student_id, phone, reason, status) VALUES (?, ?, ?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$full_name, $email, $student_id, $phone, $reason]);

} catch (PDOException $e) {
    header("Location: request_access.php?error=db_error");
    exit;
}

// Logger l'action pour le super-admin
require_once '../sup-admin/functions.php';
logAction('SYSTEM', 'NEW_ACCESS_REQUEST', "Nouvelle demande de $full_name ($student_id)", 0);

// Rediriger vers la page de succès
header("Location: request_access.php?success=true");
exit;
?>

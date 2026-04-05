<?php
session_start();
require_once 'db_connect.php';
require_once 'sup-admin/functions.php';

// Check if already logged in
if (isset($_SESSION['electeur_id'])) {
    header('Location: vote.php');
    exit;
}

// Bloquer le vote pour le Super-Admin connecté
if (isset($_SESSION['role']) && $_SESSION['role'] === 'super-admin') {
    header('Location: connexion.php?error=admin_active_session');
    exit;
}

// Handle GET requests with errors
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
    $error_messages = [
        'invalid_credentials' => 'Code ou nom introuvable. Veuillez vérifier vos informations.',
        'not_authorized' => 'Vous n\'êtes pas autorisé à voter.',
        'already_voted' => 'Vous avez déjà voté lors de cette élection.',
        'voting_closed' => 'Le scrutin est actuellement fermé.',
        'voting_disabled' => 'Le vote n\'est pas encore activé.',
        'validation_error' => 'Erreur de validation. Veuillez compléter tous les champs.',
        'admin_cannot_vote' => 'Un administrateur ne peut pas participer au vote.',
        'maintenance' => 'Le système est actuellement en maintenance technique. Réessayez plus tard.',
    ];
    
    // Redirect back to connexion with error
    $msg = $error_messages[$error] ?? 'Une erreur est survenue. Veuillez réessayer.';
    header('Location: connexion.php?error=' . $error);
    exit;
}

// Only process POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: connexion.php');
    exit;
}

// Get POST data
$code_etudiant = isset($_POST['code_etudiant']) ? trim($_POST['code_etudiant']) : '';
$nom_prenom = isset($_POST['nom_prenom']) ? trim($_POST['nom_prenom']) : '';
$niveau = isset($_POST['niveau']) ? trim($_POST['niveau']) : '';

// Validation
if (empty($code_etudiant) || empty($nom_prenom) || empty($niveau)) {
    header('Location: connexion.php?error=validation_error');
    exit;
}

if (strlen($code_etudiant) < 3 || strlen($nom_prenom) < 3) {
    header('Location: connexion.php?error=validation_error');
    exit;
}

// Validate niveau
$valid_niveaux = ['Licence', 'Master', 'Administration'];
if (!in_array($niveau, $valid_niveaux)) {
    header('Location: connexion.php?error=validation_error');
    exit;
}

// Charger la configuration système depuis la Database
try {
    $stmt_config = $pdo->query("SELECT config_key, config_value FROM system_config");
    $config = [];
    while ($row = $stmt_config->fetch()) {
        $config[$row['config_key']] = $row['config_value'];
    }
} catch (PDOException $e) {
    header('Location: connexion.php?error=voting_disabled');
    exit;
}

// Check if voting is enabled
if (!isset($config['enable_voting']) || $config['enable_voting'] != '1') {
    header('Location: connexion.php?error=voting_disabled');
    exit;
}

// Check if in maintenance mode
if (isset($config['maintenance_mode']) && $config['maintenance_mode'] == '1') {
    header('Location: connexion.php?error=maintenance');
    exit;
}

// Check closing time
if (isset($config['closing_time'])) {
    $now = new DateTime();
    $closing = DateTime::createFromFormat('H:i', $config['closing_time']);
    if ($closing && $now > $closing) {
        header('Location: connexion.php?error=voting_closed');
        exit;
    }
}

// Vérifier si l'utilisateur est un Administrateur enregistré
$stmt_admin = $pdo->prepare("SELECT id FROM admins WHERE LOWER(code_etudiant) = LOWER(?)");
$stmt_admin->execute([$code_etudiant]);
if ($stmt_admin->fetch()) {
    header('Location: connexion.php?error=admin_cannot_vote');
    exit;
}

// Rechercher l'électeur dans la base de données
$stmt = $pdo->prepare("SELECT * FROM votants WHERE LOWER(code_etudiant) = LOWER(?) AND LOWER(nom_prenom) = LOWER(?) AND niveau = ?");
$stmt->execute([$code_etudiant, $nom_prenom, $niveau]);
$votant_found = $stmt->fetch();

if (!$votant_found) {
    header('Location: connexion.php?error=invalid_credentials');
    exit;
}

// Check if already voted
if (isset($votant_found['a_vote']) && $votant_found['a_vote']) {
    header('Location: connexion.php?error=already_voted');
    exit;
}

// Set session variables
session_regenerate_id(true); // Régénère l'ID pour empêcher la fixation de session
$_SESSION['electeur_id'] = $votant_found['id'];
$_SESSION['nom_prenom'] = $votant_found['nom_prenom'];
$_SESSION['code_etudiant'] = $votant_found['code_etudiant'];
$_SESSION['niveau'] = $votant_found['niveau'];
$_SESSION['login_time'] = date('Y-m-d H:i:s');

// Log activity
logAction($_SESSION['nom_prenom'], 'VOTER_LOGIN', "Électeur connecté (ID: {$_SESSION['electeur_id']})");

// Redirect to voting page
header('Location: vote.php');
exit;
?>

<?php
session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['electeur_id'])) {
    http_response_code(401);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    exit;
}

// Get candidate ID
$candidate_id = isset($_POST['candidate_id']) ? trim($_POST['candidate_id']) : '';

if (empty($candidate_id)) {
    http_response_code(400);
    exit;
}

try {
    $pdo->beginTransaction();

    // Charger la configuration système
    $stmt_config = $pdo->query("SELECT config_key, config_value FROM system_config");
    $config = $stmt_config->fetchAll(PDO::FETCH_KEY_PAIR);

    // Vérifier si le vote est activé
    if (($config['enable_voting'] ?? '0') !== '1' || ($config['maintenance_mode'] ?? '0') === '1') {
        http_response_code(403);
        exit;
    }

    // Vérifier si l'électeur a déjà voté
    $stmt_check = $pdo->prepare("SELECT a_vote FROM votants WHERE id = ? FOR UPDATE");
    $stmt_check->execute([$_SESSION['electeur_id']]);
    $voter = $stmt_check->fetch();

    if (!$voter || $voter['a_vote']) {
        http_response_code(403);
        exit;
    }

    // RÈGLE : Vote double pour l'administration
    $vote_weight = ($_SESSION['niveau'] === 'Administration') ? 2 : 1;

    // Incrémenter les votes du candidat selon le poids
    $stmt_cand = $pdo->prepare("UPDATE candidats SET votes = votes + ? WHERE id = ?");
    $stmt_cand->execute([$vote_weight, $candidate_id]);

    if ($stmt_cand->rowCount() === 0) {
        $pdo->rollBack();
        http_response_code(404);
        exit;
    }

    // Marquer l'électeur comme ayant voté
    $stmt_voter = $pdo->prepare("UPDATE votants SET a_vote = 1, date_vote = NOW(), candidate_id = ? WHERE id = ?");
    $stmt_voter->execute([$candidate_id, $_SESSION['electeur_id']]);

    // Sauvegarder l'heure exacte du vote (heure de Dakar grâce au réglage dans db_connect)
    $_SESSION['heure_du_vote'] = date('H:i:s');

    $pdo->commit();

    // Log activity via functions.php
    require_once 'sup-admin/functions.php';
    logAction($_SESSION['nom_prenom'], 'VOTE_CAST', "A voté pour le candidat ID: $candidate_id", 0);

    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Vote enregistré']);
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    exit;
}

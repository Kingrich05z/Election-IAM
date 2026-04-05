<?php
session_start();
require_once '../db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
    die("Accès refusé");
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM archives WHERE id = ?");
    $stmt->execute([$id]);
    $archive = $stmt->fetch();

    if (!$archive) {
        die("Archive introuvable");
    }

    // Nom du fichier
    $filename = "archive_" . str_replace(' ', '_', $archive['election_name']) . "_" . date('Y-m-d') . ".csv";

    // Headers pour forcer le téléchargement
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    // Créer le pointeur de fichier pour la sortie
    $output = fopen('php://output', 'w');
    
    // UTF-8 BOM pour qu'Excel reconnaisse les accents
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // En-têtes des colonnes
    fputcsv($output, ['ID', 'Nom de l\'élection', 'Date', 'Total Votants', 'Total Candidats', 'Taux de Participation (%)', 'Vainqueur', 'Date d\'archivage']);

    // Données
    fputcsv($output, [$archive['id'], $archive['election_name'], $archive['election_date'], $archive['total_voters'], $archive['total_candidates'], $archive['participation_rate'], $archive['winner_name'], $archive['created_at']]);

    fclose($output);
    exit;
} catch (PDOException $e) {
    die("Erreur lors de l'export : " . $e->getMessage());
}
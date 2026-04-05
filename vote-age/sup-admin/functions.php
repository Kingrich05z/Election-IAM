<?php
/**
 * Super Admin Dashboard Functions
 * Gestion des fonctions critiques du dashboard super-admin
 */

// Assurez-vous que la session est démarrée pour utiliser $_SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Fonction de logging des actions
function logAction($admin, $type, $details, $is_warning = 0) {
    global $pdo;
    if (!isset($pdo)) { 
        require_once __DIR__ . '/../db_connect.php'; 
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO logs (admin, type, details, is_warning) VALUES (?, ?, ?, ?)");
        $stmt->execute([$admin, $type, $details, $is_warning]);
    } catch (PDOException $e) {
        error_log("Database Logging Failed: " . $e->getMessage());
    }

    if ($is_warning) {
        error_log("[SUPER-ADMIN-WARNING] $type - $details");
    }
}

/**
 * Récupère les statistiques du dashboard
 */
function getDashboardStats() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    try {
        // Récupérer la configuration pour le calcul du temps restant
        $stmt_cfg = $pdo->query("SELECT config_key, config_value FROM system_config WHERE config_key IN ('election_date', 'closing_time')");
        $cfg = $stmt_cfg->fetchAll(PDO::FETCH_KEY_PAIR);
        $closing_dt = ($cfg['election_date'] ?? date('Y-m-d')) . ' ' . ($cfg['closing_time'] ?? '18:00');

        // Compter les votes
        $total_votes = $pdo->query("SELECT COUNT(*) FROM votants WHERE a_vote = 1")->fetchColumn();
        $total_electeurs = $pdo->query("SELECT COUNT(*) FROM votants")->fetchColumn();
        $participation = ($total_electeurs > 0) ? round(($total_votes / $total_electeurs) * 100) : 0;

        // Récupérer les résultats par candidat
        $stmt = $pdo->query("SELECT nom_parti as name, votes, couleur FROM candidats ORDER BY votes DESC");
        $results = $stmt->fetchAll();
        
        foreach($results as &$r) {
            $r['percentage'] = ($total_votes > 0) ? round(($r['votes'] / $total_votes) * 100) : 0;
        }

        $stats = [
            'total_votes' => $total_votes,
            'total_electeurs' => $total_electeurs,
            'participation_rate' => $participation,
            'closing_datetime' => $closing_dt,
            'time_remaining' => '--:--:--',
            'results' => $results
        ];
    } catch (PDOException $e) {
        return [
            'total_votes' => 0, 'total_electeurs' => 0, 'participation_rate' => 0,
            'results' => []
        ];
    }
    return $stats;
}

/**
 * Récupère les actions récentes
 */
function getRecentActions($limit = 10) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    try {
        $stmt = $pdo->prepare("SELECT DATE_FORMAT(timestamp, '%H:%i') as time, admin, details as action FROM logs ORDER BY timestamp DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Vérifie si les votes sont bloqués
 */
function areVotesBlocked() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    try {
        $stmt = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'enable_voting'");
        $stmt->execute();
        $res = $stmt->fetch();
        // Le vote est bloqué si la valeur n'est pas '1'
        return !($res && $res['config_value'] == '1');
    } catch (PDOException $e) {
        return true; // Par sécurité, on bloque si erreur DB
    }
}

/**
 * Bloque ou débloque les votes
 */
function toggleVoteBlock($status) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    try {
        $value = $status ? '0' : '1'; // status true = bloquer (0), false = activer (1)
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('enable_voting', ?)");
        $stmt->execute([$value]);
        
        logAction($_SESSION['user'] ?? 'unknown', 'VOTE_BLOCK', 'Votes ' . ($status ? 'bloqués' : 'débloqués'), 1);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Publie les résultats
 */
function publishResults() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
        return ['success' => false, 'message' => 'Accès denied'];
    }
    
    // Les votes doivent être bloqués avant la publication officielle
    if (!areVotesBlocked()) {
        return ['success' => false, 'message' => 'Veuillez d\'abord bloquer les votes avant de publier les résultats.'];
    }
    
    try {
        // 1. Récupérer les deux premiers candidats
        $stmt = $pdo->query("SELECT id, nom_candidat, votes FROM candidats ORDER BY votes DESC LIMIT 2");
        $top = $stmt->fetchAll();

        // 2. Vérifier s'il y a égalité en tête (et qu'il y a au moins un vote)
        if (count($top) >= 2 && $top[0]['votes'] > 0 && $top[0]['votes'] == $top[1]['votes']) {
            // DÉTECTION D'ÉGALITÉ -> PASSAGE AU 2EME TOUR
            $pdo->beginTransaction();

            // Incrémenter le numéro du tour
            $stmt_round = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'current_round'");
            $stmt_round->execute();
            $current_round = (int)($stmt_round->fetchColumn() ?: 1);
            $next_round = $current_round + 1;

            $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('current_round', ?)")->execute([$next_round]);
            
            // Réinitialiser les votes des candidats
            $pdo->exec("UPDATE candidats SET votes = 0");
            
            // Autoriser à nouveau tous les votants
            $pdo->exec("UPDATE votants SET a_vote = 0, date_vote = NULL, candidate_id = NULL");
            
            // Débloquer les votes pour le nouveau tour
            $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('enable_voting', '1')")->execute();
            $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('results_published', '0')")->execute();

            $pdo->commit();
            
            logAction($_SESSION['user'] ?? 'Master-Admin', 'ROUND_TWO_TRIGGERED', "Égalité détectée ($current_round round). Passage au tour $next_round.", 1);
            
            return [
                'success' => true, 
                'is_tie' => true, 
                'message' => "ÉGALITÉ PARFAITE ! Le système a été réinitialisé pour le tour $next_round. Les étudiants peuvent voter à nouveau."
            ];
        }

        // 3. Sinon (Vainqueur clair), on publie normalement
        $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('results_published', '1')")->execute();
        logAction($_SESSION['user'] ?? 'unknown', 'PUBLISH_RESULTS', 'Publication officielle des résultats du scrutin', 1);
        return ['success' => true, 'is_tie' => false, 'message' => 'Résultats publiés avec succès !'];

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['success' => false, 'message' => 'Erreur lors de la publication : ' . $e->getMessage()];
    }
}

/**
 * Vérifie si les résultats ont été publiés
 */
function isResultsPublished() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    $stmt = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'results_published'");
    $stmt->execute();
    $res = $stmt->fetch();
    return ($res && $res['config_value'] == '1');
}

/**
 * Récupère la liste de tous les candidats enregistrés.
 */
function getCandidatesList() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        return [];
    }

    try {
        $stmt = $pdo->query("SELECT id, nom_candidat, nom_parti, biographie, logo, programme, votes, couleur FROM candidats ORDER BY nom_candidat ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Failed to get candidates list: " . $e->getMessage());
        return [];
    }
}

/**
 * Réinitialise complètement l'état de l'élection pour un nouveau cycle.
 * - Dépublie les résultats.
 * - Réinitialise tous les votes des candidats.
 * - Réinitialise le statut de vote de tous les électeurs.
 * - Active le vote et réinitialise le tour à 1.
 */
function resetElection() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
        return ['success' => false, 'message' => 'Accès refusé.'];
    }

    try {
        $pdo->beginTransaction();

        // 1. Dépublier les résultats
        $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('results_published', '0')")->execute();

        // 2. Réinitialiser tous les votes des candidats
        $pdo->exec("UPDATE candidats SET votes = 0");

        // 3. Réinitialiser le statut de vote de tous les électeurs
        $pdo->exec("UPDATE votants SET a_vote = 0, date_vote = NULL, candidate_id = NULL");

        // 4. Activer le vote (pour le nouveau cycle)
        $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('enable_voting', '1')")->execute();

        // 5. Réinitialiser le tour actuel à 1
        $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('current_round', '1')")->execute();

        $pdo->commit();
        logAction($_SESSION['user'] ?? 'Master-Admin', 'ELECTION_RESET', 'L\'élection a été complètement réinitialisée pour un nouveau cycle.', 1);
        return ['success' => true, 'message' => 'L\'élection a été réinitialisée avec succès.'];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['success' => false, 'message' => 'Erreur lors de la réinitialisation de l\'élection : ' . $e->getMessage()];
    }
}

/**
 * Récupère la liste de tous les votants enregistrés.
 */
function getVotersList() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        // Si l'accès n'est pas autorisé, retourner un tableau vide ou lever une erreur
        // Pour cette fonction, un tableau vide est plus sûr.
        return [];
    }

    try {
        $stmt = $pdo->query("SELECT id, code_etudiant, nom_prenom, niveau, a_vote, date_vote, candidate_id FROM votants ORDER BY nom_prenom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Failed to get voters list: " . $e->getMessage());
        return [];
    }
}

/**
 * Ajoute un nouveau votant dans la base de données
 */
function addVoter($code, $nom, $niveau) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        return ['success' => false, 'message' => 'Accès refusé.'];
    }

    try {
        // Vérification des niveaux valides
        $valid_niveaux = ['Licence', 'Master', 'Administration'];
        if (!in_array($niveau, $valid_niveaux)) {
            return ['success' => false, 'message' => 'Niveau d\'études invalide.'];
        }

        $stmt = $pdo->prepare("INSERT INTO votants (code_etudiant, nom_prenom, niveau, a_vote) VALUES (?, ?, ?, 0)");
        $stmt->execute([$code, $nom, $niveau]);
        
        logAction($_SESSION['user'] ?? 'Edit-User', 'ADD_VOTER', "Électeur ajouté : $nom ($code) - $niveau", 0);
        return ['success' => true, 'message' => 'Votant ajouté avec succès.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Erreur lors de l\'ajout : ' . $e->getMessage()];
    }
}

/**
 * Supprime un votant de la base de données.
 */
function deleteVoter($voter_id) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        return ['success' => false, 'message' => 'Accès refusé.'];
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM votants WHERE id = ?");
        $stmt->execute([$voter_id]);
        
        logAction($_SESSION['user'] ?? 'Edit-User', 'DELETE_VOTER', "Électeur ID: $voter_id supprimé.", 1);
        return ['success' => true, 'message' => 'Votant supprimé avec succès.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Erreur lors de la suppression : ' . $e->getMessage()];
    }
}

/**
 * Supprime un candidat et gère les contraintes d'intégrité
 */
function deleteCandidate($candidate_id) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        return ['success' => false, 'message' => 'Accès refusé.'];
    }

    try {
        $pdo->beginTransaction();

        // 1. Récupérer infos pour fichiers et logs
        $stmt_info = $pdo->prepare("SELECT nom_candidat, logo, programme FROM candidats WHERE id = ?");
        $stmt_info->execute([$candidate_id]);
        $candidate = $stmt_info->fetch();

        if (!$candidate) {
            $pdo->rollBack();
            return ['success' => false, 'message' => 'Candidat introuvable.'];
        }

        // 2. Détacher les votes (évite l'erreur de clé étrangère)
        $stmt_reset = $pdo->prepare("UPDATE votants SET a_vote = 0, date_vote = NULL, candidate_id = NULL WHERE candidate_id = ?");
        $stmt_reset->execute([$candidate_id]);

        // 3. Supprimer les fichiers physiques
        $root = dirname(__DIR__) . '/';
        $logo_clean = str_replace('../../', '', $candidate['logo']);
        if (!empty($logo_clean) && file_exists($root . $logo_clean)) {
            @unlink($root . $logo_clean);
        }
        $prog_clean = str_replace('../../', '', $candidate['programme']);
        if (!empty($prog_clean) && file_exists($root . $prog_clean)) {
            @unlink($root . $prog_clean);
        }

        // 4. Suppression finale
        $stmt = $pdo->prepare("DELETE FROM candidats WHERE id = ?");
        $stmt->execute([$candidate_id]);

        $pdo->commit();
        logAction($_SESSION['user'] ?? 'Edit-User', 'DELETE_CANDIDATE', "Candidat '{$candidate['nom_candidat']}' supprimé.", 1);
        return ['success' => true, 'message' => 'Candidat supprimé avec succès.'];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['success' => false, 'message' => 'Erreur : ' . $e->getMessage()];
    }
}

/**
 * Sécurité: Détecte les tentatives de capture d'écran
 */
function secureSession() {
    // Vérifier la session
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'super-admin') {
        header("Location: super_admin_login.php");
        exit;
    }
    
    // Headers de sécurité
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

/**
 * Enregistre les demandes d'accès admin
 */
function createAccessRequest($email, $reason) {
    // TODO: Sauvegarder dans DB
    logAction('system', 'ACCESS_REQUEST', "Demande de $email: $reason");
    return true;
}

/**
 * Récupère les demandes en attente
 */
function getPendingRequests() {
    global $pdo;
    if (!isset($pdo)) {
        require_once __DIR__ . '/../db_connect.php';
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM access_requests WHERE status = 'pending' ORDER BY timestamp DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Approuve une demande d'accès
 */
function approveAccessRequest($request_id) {
    // TODO: Mettre à jour DB
    logAction($_SESSION['user'] ?? 'unknown', 'APPROVE_REQUEST', "Request ID: $request_id", 1);
    return true;
}

/**
 * Récupère la liste des admins
 */
function getAdminsList() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    try {
        $stmt = $pdo->query("SELECT id, nom as full_name, code_etudiant as student_id, role FROM admins ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Supprime un administrateur
 */
function deleteAdmin($admin_id) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    
    try {
        // Récupérer les infos pour le log avant suppression
        $stmt_info = $pdo->prepare("SELECT nom FROM admins WHERE id = ?");
        $stmt_info->execute([$admin_id]);
        $admin = $stmt_info->fetch();

        if ($admin) {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$admin_id]);
            logAction($_SESSION['user'] ?? 'unknown', 'DELETE_ADMIN', "Admin révoqué : " . $admin['nom'], 1);
            return true;
        }
        return false;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Envoie une annonce
 */
function sendAnnouncement($title, $content) {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }

    if (empty($title) || empty($content)) {
        return false;
    }
    
    try {
        // Sauvegarde dans system_config pour un accès global facile
        $stmt = $pdo->prepare("REPLACE INTO system_config (config_key, config_value) VALUES ('announcement_title', ?), ('announcement_content', ?), ('announcement_active', '1')");
        $stmt->execute([$title, $content]);
        
        logAction($_SESSION['user'] ?? 'unknown', 'ANNOUNCEMENT', "Title: $title", 0);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Récupère l'annonce active
 */
function getActiveAnnouncement() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    
    $stmt = $pdo->query("SELECT config_key, config_value FROM system_config WHERE config_key IN ('announcement_title', 'announcement_content', 'announcement_active')");
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

/**
 * Supprime (désactive) l'annonce actuelle
 */
function deleteAnnouncement() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    
    try {
        $stmt = $pdo->prepare("UPDATE system_config SET config_value = '0' WHERE config_key = 'announcement_active'");
        $stmt->execute();
        logAction($_SESSION['user'] ?? 'unknown', 'ANNOUNCEMENT_DELETED', "Annonce retirée", 0);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Récupère la liste des archives d'élections passées
 */
function getArchivesList() {
    global $pdo;
    if (!isset($pdo)) { require_once __DIR__ . '/../db_connect.php'; }
    
    try {
        $stmt = $pdo->query("SELECT * FROM archives ORDER BY election_date DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}
?>
<?php
session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['electeur_id'])) {
    header('Location: connexion.php');
    exit;
}

// Check if already voted
$stmt_voted = $pdo->prepare("SELECT a_vote FROM votants WHERE id = ?");
$stmt_voted->execute([$_SESSION['electeur_id']]);
$voter_status = $stmt_voted->fetch();

if ($voter_status && $voter_status['a_vote']) {
    header('Location: resultat.php');
    exit;
}

// Charger les candidats depuis la Database
try {
    // On trie par ID pour voir les plus récents en premier
    $stmt_cands = $pdo->query("SELECT * FROM candidats ORDER BY id DESC");
    $candidats = $stmt_cands->fetchAll();
} catch (PDOException $e) {
    $candidats = [];
}

// Charger la configuration depuis la Database
try {
    $stmt_config = $pdo->query("SELECT config_key, config_value FROM system_config");
    $config = [];
    while ($row = $stmt_config->fetch()) {
        $config[$row['config_key']] = $row['config_value'];
    }
} catch (PDOException $e) {
    $config = [];
}

// Check voting status
$voting_enabled = isset($config['enable_voting']) && $config['enable_voting'] == '1';
$maintenance_mode = isset($config['maintenance_mode']) && $config['maintenance_mode'] == '1';

// Check closing time
$time_remaining = null;
$closing_datetime_str = ($config['election_date'] ?? date('Y-m-d')) . ' ' . ($config['closing_time'] ?? '18:00');
$closing_target = new DateTime($closing_datetime_str);
$now = new DateTime();

if ($maintenance_mode) {
    $voting_enabled = false;
    $voting_message = "🚧 SYSTÈME EN MAINTENANCE : La Commission Électorale effectue actuellement des mises à jour techniques. Veuillez patienter.";
} elseif (!$voting_enabled) {
    $voting_enabled = false;
    $voting_message = "Le vote a été temporairement désactivé par l'administrateur.";
} elseif ($now > $closing_target) {
    $voting_message = "Le scrutin est désormais clos depuis le " . $closing_target->format('d/m/Y à H:i') . ".";
    $voting_enabled = false;
} elseif ($voting_enabled) {
    $interval = $now->diff($closing_target);
    // Calcul du total d'heures (incluant les jours si l'élection est lointaine)
    $total_hours = ($interval->days * 24) + $interval->h;
    $time_remaining = sprintf("%02d:%02d:%02d", $total_hours, $interval->i, $interval->s);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote - Élections Présidentielles AGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style_vote.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="vote-nav">
        <div class="nav-left">
            <h1 class="nav-title"><i class="fas fa-ballot-check"></i> Vote</h1>
            <span class="nav-info">Élections Présidentielles AGE - IAM 2026</span>
        </div>
        <div class="nav-right">
            <div class="voter-info">
                <div class="voter-card">
                    <i class="fas fa-user-circle"></i>
                    <div class="voter-details">
                        <span class="voter-name"><?php echo htmlspecialchars($_SESSION['nom_prenom']); ?></span>
                        <span class="voter-code"><?php echo htmlspecialchars($_SESSION['code_etudiant']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Time Remaining -->
    <?php if ($time_remaining !== null): ?>
    <div class="time-banner">
        <i class="fas fa-hourglass-end"></i>
        <span id="timer-display">Temps restant: <strong><?php echo $time_remaining; ?></strong></span>
    </div>
    <?php endif; ?>

    <!-- Main Container -->
    <div class="vote-container">
        <!-- Voting Disabled Message -->
        <?php if (!$voting_enabled): ?>
        <div class="voting-disabled">
            <div class="disabled-card">
                <i class="fas fa-lock-open"></i>
                <h2>Scrutin Fermé</h2>
                <p><?php echo isset($voting_message) ? htmlspecialchars($voting_message) : 'Le scrutin n\'est pas disponible pour le moment.'; ?></p>
                <button class="btn-primary" onclick="window.location.href='resultat.php'">
                    <i class="fas fa-chart-bar"></i> Voir les Résultats
                </button>
            </div>
        </div>
        <?php else: ?>
        
        <!-- Candidates Grid -->
        <div class="candidates-header">
            <h2><i class="fas fa-person-chalkboard"></i> Sélectionnez Votre Candidat</h2>
            <p>Vous pouvez voter pour un seul candidat</p>
        </div>

        <div class="candidates-grid">
            <?php if (empty($candidats)): ?>
            <div class="no-candidates">
                <i class="fas fa-inbox"></i>
                <p>Aucun candidat disponible pour le moment.</p>
            </div>
            <?php else: ?>
                <?php foreach ($candidats as $candidat): ?>
                <div class="candidate-card">
                    <div class="candidate-header">
                        <?php 
                        // Correction du chemin du logo pour gérer les anciens chemins JSON (../../)
                        $logo_display_path = $candidat['logo'];
                        if (strpos($logo_display_path, '../../') === 0) {
                            $logo_display_path = str_replace('../../', '', $logo_display_path);
                        }
                        ?>
                        <?php if (!empty($logo_display_path) && file_exists($logo_display_path)): ?>
                        <img src="<?php echo htmlspecialchars($logo_display_path); ?>" alt="Logo" class="candidate-logo">
                        <?php else: ?>
                        <div class="candidate-logo-placeholder">
                            <i class="fas fa-photo-video"></i>
                        </div>
                        <?php endif; ?>
                        <div class="color-indicator" style="background-color: <?php echo htmlspecialchars($candidat['couleur']); ?>"></div>
                    </div>

                    <div class="candidate-info">
                        <div class="candidate-party"><?php echo htmlspecialchars($candidat['nom_parti']); ?></div>
                        <h3><?php echo htmlspecialchars($candidat['nom_candidat']); ?></h3>
                        
                        <?php if (!empty($candidat['biographie'])): ?>
                        <p class="candidate-bio"><?php echo htmlspecialchars(substr($candidat['biographie'], 0, 100)); ?>...</p>
                        <?php endif; ?>

                        <?php if (!empty($candidat['programme'])): ?>
                        <?php 
                        $programme_display_path = $candidat['programme'];
                        if (strpos($programme_display_path, '../../') === 0) {
                            $programme_display_path = str_replace('../../', '', $programme_display_path);
                        }
                        ?>
                        <a href="<?php echo htmlspecialchars($programme_display_path); ?>" target="_blank" class="btn-programme" style="display: block; margin-bottom: 15px; color: var(--accent-green); text-decoration: none; font-size: 0.9rem; font-weight: 600;">
                            <i class="fas fa-file-pdf"></i> Voir le programme
                        </a>
                        <?php endif; ?>

                        <button class="btn-vote" onclick="openVoteConfirm('<?php echo htmlspecialchars($candidat['id']); ?>', '<?php echo htmlspecialchars($candidat['nom_candidat']); ?>', '<?php echo htmlspecialchars($candidat['nom_parti']); ?>')">
                            <i class="fas fa-check"></i> Voter pour
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php endif; ?>
    </div>

    <!-- Vote Confirmation Modal -->
    <div class="modal-overlay" id="voteModal" onclick="closeVoteConfirm(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2><i class="fas fa-question-circle"></i> Confirmer votre vote</h2>
                <button class="modal-close" onclick="closeVoteConfirm()"><i class="fas fa-times"></i></button>
            </div>

            <div class="modal-body">
                <p class="confirmation-text">Êtes-vous sûr de vouloir voter pour:</p>
                <div class="selected-candidate">
                    <div class="selected-party" id="selectedParty"></div>
                    <h3 id="selectedName"></h3>
                </div>
                <p class="warning-text"><i class="fas fa-exclamation-triangle"></i> Cette action est irréversible.</p>
            </div>

            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeVoteConfirm()">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button class="btn-primary" onclick="submitVote()">
                    <i class="fas fa-check"></i> Confirmer le vote
                </button>
            </div>
        </div>
    </div>

    <script>
        let selectedCandidateId = null;
        let isSubmittingVote = false;

        // Empêcher de quitter la page
        window.addEventListener('beforeunload', function (e) {
            if (!isSubmittingVote) {
                e.preventDefault();
                e.returnValue = 'Vous devez voter avant de quitter cette page.';
            }
        });

        function openVoteConfirm(candidateId, candidateName, partyName) {
            selectedCandidateId = candidateId;
            document.getElementById('selectedName').textContent = candidateName;
            document.getElementById('selectedParty').textContent = partyName;
            document.getElementById('voteModal').classList.add('active');
        }

        function closeVoteConfirm(event) {
            if (event && event.target.id !== 'voteModal') return;
            document.getElementById('voteModal').classList.remove('active');
            selectedCandidateId = null;
        }

        function submitVote() {
            if (!selectedCandidateId) return;

            const formData = new FormData();
            formData.append('candidate_id', selectedCandidateId);

            fetch('process_vote.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    isSubmittingVote = true; // Autoriser la redirection
                    window.location.href = 'vote_success.php';
                } else {
                    alert('Une erreur est survenue lors du vote. Veuillez réessayer.');
                    closeVoteConfirm();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Une erreur est survenue. Veuillez réessayer.');
                closeVoteConfirm();
            });
        }

        // Gestion du compte à rebours en temps réel
        <?php if ($time_remaining !== null): ?>
        const targetDate = new Date("<?php echo $closing_target->format('Y-m-d\TH:i:s'); ?>").getTime();
        const timerElement = document.querySelector('#timer-display strong');

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance <= 0) {
                clearInterval(timerInterval);
                location.reload(); // Recharger pour afficher le message "Scrutin Fermé"
                return;
            }

            // Calcul des heures, minutes et secondes
            const hours = Math.floor(distance / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            if (timerElement) {
                timerElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }
        }
        const timerInterval = setInterval(updateCountdown, 1000);
        updateCountdown(); // Appel immédiat pour éviter le délai d'une seconde
        <?php endif; ?>
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Électeur | Élections Présidentielles AGE - IAM</title>
    <link rel="stylesheet" href="css/style_connexion.css?v=1.2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php
    session_start();
    
    require_once 'db_connect.php';

    // Vérifier si l'utilisateur est déjà connecté
    if (isset($_SESSION['electeur_id'])) {
        header("Location: vote.php");
        exit();
    }

    // Charger la configuration système pour vérifier le mode maintenance
    $system_config = [];
    try {
        $stmt_config = $pdo->query("SELECT config_key, config_value FROM system_config");
        while ($row = $stmt_config->fetch()) {
            $system_config[$row['config_key']] = $row['config_value'];
        }
    } catch (PDOException $e) {
        error_log("Failed to load system config in connexion.php: " . $e->getMessage());
    }
    $maintenance_mode_active = isset($system_config['maintenance_mode']) && $system_config['maintenance_mode'] == '1';
    ?>

    <div class="connexion-container">
        <!-- Navigation -->
        <nav class="connexion-nav">
            <a href="index.php" class="nav-btn" title="Accueil">
                <i class="fas fa-home"></i>
            </a>
        </nav>

        <!-- Main Content -->
        <div class="connexion-content">
            <div class="connexion-card">
                <!-- Header -->
                <div class="card-header">
                    <img src="images/IAMLOH.jpg" alt="Logo IAM" class="logo-connexion">
                    <h1>Espace Électeur</h1>
                    <p class="subtitle">Élections Présidentielles AGE - IAM</p>
                </div>

                <!-- Messages d'erreur/succès -->
                <?php
                if (isset($_GET['error'])) {
                    $error_msg = 'Une erreur s\'est produite.';
                    if ($_GET['error'] === 'invalid_credentials') {
                        $error_msg = 'Identifiants non reconnus ou vous n\'êtes pas inscrit sur la liste électorale.';
                    } elseif ($_GET['error'] === 'not_authorized') {
                        $error_msg = 'Accès non autorisé pour ce profil utilisateur.';
                    } elseif ($_GET['error'] === 'already_voted') {
                        $error_msg = 'Vous avez déjà exprimé votre vote pour cette élection.';
                    } elseif ($_GET['error'] === 'voting_closed') {
                        $error_msg = 'Le vote est actuellement fermé.';
                    } elseif ($_GET['error'] === 'admin_cannot_vote') {
                        $error_msg = 'Accès refusé : Votre identifiant est enregistré en tant que membre de la Commission (CEI).';
                    } elseif ($_GET['error'] === 'admin_active_session') {
                        $error_msg = 'Action impossible : Une session Administrateur est active sur ce navigateur. Veuillez vous déconnecter pour voter.';
                    } elseif ($_GET['error'] === 'maintenance') {
                        $error_msg = '🚧 SYSTÈME EN MAINTENANCE : L\'accès est temporairement suspendu par la Commission Électorale.';
                    }
                    echo '
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <p>' . htmlspecialchars($error_msg) . '</p>
                        <button class="close-alert" onclick="this.parentElement.style.display=\'none\'">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    ';
                }
                ?>
                <?php if ($maintenance_mode_active && !isset($_GET['error'])): // Afficher l'avertissement si le mode maintenance est actif et qu'il n'y a pas déjà une erreur spécifique ?>
                <div class="alert alert-warning">
                    <i class="fas fa-tools"></i>
                    <p>🚧 SYSTÈME EN MAINTENANCE : La Commission Électorale effectue actuellement des mises à jour techniques. Veuillez patienter.</p>
                </div>
                <?php endif; ?>

                <!-- Form -->
                <form action="verifier_electeur.php" method="POST" id="connexionForm" class="connexion-form"
                      <?php echo $maintenance_mode_active ? 'style="pointer-events: none; opacity: 0.6;"' : ''; ?>>
                    
                    <!-- Code Étudiant -->
                    <div class="form-group">
                        <label for="code_etudiant">
                            <i class="fas fa-id-card"></i> Code Étudiant
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                id="code_etudiant"
                                name="code_etudiant" 
                                placeholder="EX: 22XX35" 
                                required
                                autocomplete="off"
                                <?php echo $maintenance_mode_active ? 'disabled' : ''; ?>>
                            <span class="input-icon"><i class="fas fa-check-circle"></i></span>
                        </div>
                    </div>

                    <!-- Nom Prénom -->
                    <div class="form-group">
                        <label for="nom_prenom">
                            <i class="fas fa-user"></i> Nom & Prénom
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                id="nom_prenom"
                                name="nom_prenom" 
                                placeholder="Ex: Saliou Kébé" 
                                required
                                autocomplete="off"
                                <?php echo $maintenance_mode_active ? 'disabled' : ''; ?>>
                            <span class="input-icon"><i class="fas fa-check-circle"></i></span>
                        </div>
                    </div>

                    <!-- Niveau d'Études -->
                    <div class="form-group">
                        <label for="niveau">
                            <i class="fas fa-graduation-cap"></i> Niveau d'Études
                        </label>
                        <div class="select-wrapper">
                            <select id="niveau" name="niveau" required
                                    <?php echo $maintenance_mode_active ? 'disabled' : ''; ?>>
                                <option value="" disabled selected>Sélectionner votre niveau</option>
                                <option value="Licence">Licence</option>
                                <option value="Master">Master</option>
                                <option value="Administration">Administration</option>
                            </select>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-connexion"
                            <?php echo $maintenance_mode_active ? 'disabled' : ''; ?>>
                        <i class="fas fa-sign-in-alt"></i> ACCÉDER AU VOTE
                    </button>
                </form>

                <!-- Footer Links -->
                <div class="card-footer">
                    <button type="button" class="help-btn" onclick="toggleHelp()">
                        <i class="fas fa-question-circle"></i> Besoin d'aide?
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Aide -->
    <div id="helpModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-info-circle"></i> Guide de Connexion</h2>
                <button class="modal-close" onclick="toggleHelp()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="help-section">
                    <h3><i class="fas fa-check"></i> Comment se connecter?</h3>
                    <ol>
                        <li>Entrez votre <strong>Code Étudiant</strong> (fourni par l'IAM)</li>
                        <li>Entrez votre <strong>Prénom et Nom</strong> (complets)</li>
                        <li>Sélectionnez votre <strong>Niveau d'Études</strong></li>
                        <li>Cliquez sur <strong>ACCÉDER AU VOTE</strong></li>
                    </ol>
                </div>

                <div class="help-section">
                    <h3><i class="fas fa-exclamation-triangle"></i> Problèmes courants</h3>
                    <ul>
                        <li><strong>Code incorrect:</strong> Vérifiez que vous avez saisi exactement votre code étudiant</li>
                        <li><strong>Non autorisé:</strong> Assurez-vous que vous êtes inscrit sur la liste électorale</li>
                        <li><strong>Vote fermé:</strong> Les votes se terminent à <strong>18h00</strong></li>
                        <li><strong>Déjà voté:</strong> Chaque étudiant ne peut voter qu'une seule fois</li>
                    </ul>
                </div>

                <div class="help-section">
                    <h3><i class="fas fa-headset"></i> Support</h3>
                    <p>Si vous continuez à avoir des problèmes, veuillez contacter:</p>
                    <p class="contact-info">
                        <i class="fas fa-envelope"></i> <strong>CEI@iam.com</strong><br>
                        <i class="fas fa-phone"></i> <strong>+221 76 282 59 38</strong>
                    </p>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn-modal-close" onclick="toggleHelp()">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleHelp() {
            const modal = document.getElementById('helpModal');
            modal.classList.toggle('active');
        }

        // Fermer le modal en cliquant en dehors
        document.getElementById('helpModal').addEventListener('click', function(e) {
            if (e.target === this) {
                toggleHelp();
            }
        });

        // Validation du formulaire
        document.getElementById('connexionForm').addEventListener('submit', function(e) {
            const codeEtudiant = document.getElementById('code_etudiant').value.trim();
            const nomPrenom = document.getElementById('nom_prenom').value.trim();
            const niveau = document.getElementById('niveau').value;

            if (!codeEtudiant || !nomPrenom || !niveau) {
                e.preventDefault();
                alert('❌ Veuillez remplir tous les champs!');
                return false;
            }

            if (codeEtudiant.length < 3) {
                e.preventDefault();
                alert('❌ Code étudiant invalide');
                return false;
            }

            if (nomPrenom.length < 3) {
                e.preventDefault();
                alert('❌ Nom et prénom invalides');
                return false;
            }
        });

        // Auto-focus sur le premier champ
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('code_etudiant').focus();
        });
    </script>
</body>
</html>
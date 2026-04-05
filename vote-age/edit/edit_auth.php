<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès Édition | CEI - Commission Électorale Indépendante</title>
    <link rel="stylesheet" href="style_edit_auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php
    session_start();
    ?>

    <div class="auth-overlay">
        <a href="../sup-admin/super_admin_login.php" class="home-btn" title="Retour au login">
            <i class="fas fa-arrow-left"></i>
        </a>

        <div class="auth-card">
            <div class="card-icon">
                <i class="fas fa-lock"></i>
            </div>

            <h2>Accès Édition</h2>
            <p class="subtitle">Entrez le code d'accès pour modifier les paramètres système</p>

            <?php
            // Afficher les erreurs
            if (isset($_GET['error']) && $_GET['error'] === 'wrong_code') {
                echo '
                <div class="error-banner">
                    <div class="banner-content">
                        <i class="fas fa-exclamation-circle"></i>
                        <div class="banner-text">
                            <strong>Code Incorrect</strong>
                            <p>Le code d\'accès saisi est incorrect. Veuillez réessayer.</p>
                        </div>
                    </div>
                    <button class="close-banner" onclick="this.parentElement.style.display=\'none\'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                ';
            }
            ?>

            <form action="process_edit_auth.php" method="POST" id="authForm">
                <div class="input-container">
                    <i class="fas fa-key"></i>
                    <input 
                        type="password" 
                        name="auth_code" 
                        id="edit_code" 
                        placeholder="Code d'accès" 
                        required
                        autocomplete="off">
                    <i class="fas fa-eye-slash toggle-eye" id="toggleEye" onclick="togglePassword()"></i>
                </div>
                
                <button type="submit" class="btn-confirm">
                    <i class="fas fa-check"></i> CONFIRMER L'ACCÈS
                </button>
            </form>

            <div class="card-footer">
                <small><i class="fas fa-shield-alt"></i> Connexion sécurisée</small>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('edit_code');
            const icon = document.getElementById('toggleEye');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        // Focus sur l'input au chargement
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('edit_code').focus();
        });

        // Fermer la banneau d'erreur automatiquement après 5 secondes
        const errorBanner = document.querySelector('.error-banner');
        if (errorBanner) {
            setTimeout(() => {
                errorBanner.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>
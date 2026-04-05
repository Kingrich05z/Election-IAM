<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identification CEI - IAM</title>
    <link rel="stylesheet" href="style_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <div class="main-container">
        <div class="background-overlay"></div>

        <div class="login-card">
            <div class="card-header">
                <a href="../index.php" class="home-icon"><i class="fas fa-home"></i></a>
                <img src="../images/cei_log.jpeg" alt="Logo CEI" class="login-logo">
                <h2>IDENTIFICATION</h2>
                <div class="warning-box">
                    <i class="fas fa-exclamation-triangle"></i> ATTENTION <i class="fas fa-exclamation-triangle"></i>
                    <p>Accès Réglementé</p>
                </div>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="error-banner" id="errorBanner" style="display: flex !important; gap: 15px; align-items: flex-start;">
                    <div class="error-icon" style="color: #ff6666; font-size: 1.8rem; flex-shrink: 0;">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="error-content">
                        <h3 style="color: #ff6666; margin: 0 0 8px 0; font-size: 1rem; font-weight: 700;">⚠️ Identifiants Incorrects</h3>
                        <p style="color: rgba(255, 255, 255, 0.8); margin: 0; font-size: 0.9rem; line-height: 1.5;">Le code étudiant ou le code d'accès que vous avez saisi est incorrect. Veuillez réessayer.</p>
                    </div>
                    <button class="error-close" onclick="document.getElementById('errorBanner').style.display='none';" type="button" style="background: rgba(220, 20, 20, 0.2); border: 1px solid rgba(220, 20, 20, 0.4); color: #ff6666; font-size: 1.1rem; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['logout'])): ?>
                <div class="success-banner">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="success-content">
                        <h3>Déconnexion Réussie</h3>
                        <p>Vous avez été déconnecté avec succès.</p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="auth_process.php" method="POST" class="login-form">
                <div class="input-group">
                    <div class="icon-box"><i class="fas fa-user"></i></div>
                    <input type="text" name="student_code" placeholder="(CODE ETUDIANT)" required>
                </div>

                <div class="input-group">
                    <div class="icon-box"><i class="fas fa-lock"></i></div>
                    <input type="password" name="access_code" id="password" placeholder="CODE D'ACCÈS" required>
                    <div class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye-slash" id="eye-icon"></i>
                    </div>
                </div>

                <button type="submit" class="confirm-btn">CONFIRMER</button>
            </form>

            <div class="card-footer">
                <a href="request_access.php" class="request-link">DEMANDER UN CODE D'ACCÈS ?</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>
</body>
</html>
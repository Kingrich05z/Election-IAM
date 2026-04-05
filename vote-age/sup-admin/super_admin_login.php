<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super-Admin | Danger Zone</title>
    <link rel="stylesheet" href="style_super.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <div class="danger-bg">
        <div class="background-overlay"></div>

        <div class="stamp-danger top-left">
            <i class="fas fa-exclamation-circle"></i> DANGER ZONE
        </div>
        <div class="stamp-danger bottom-right">
            DANGER ZONE <i class="fas fa-exclamation-circle"></i>
        </div>

        <div class="super-card">
            <div class="card-header-icons">
                <a href="../edit/edit_auth.php" class="edit-icon" title="Gestion des Données">
                    <i class="fas fa-edit"></i>
                </a>

                <a href="../index.php" class="home-icon" title="Accueil">
                    <i class="fas fa-home"></i>
                </a>
                <div class="danger-indicator">
                    <i class="fas fa-shield-alt"></i> SUPER ADMIN
                </div>
            </div>

            <img src="../images/cei_log.jpeg" alt="Logo CEI" class="logo-super">

            <h2>SUPER-ADMIN</h2>

            <div class="warning-badge">
                <i class="fas fa-exclamation-triangle"></i> ATTENTION <i class="fas fa-exclamation-triangle"></i>
                <p>Accès Réglementé</p>
            </div>

            <div class="lock-icon-container">
                <div class="lock-box">
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <form action="super_auth.php" method="POST" class="super-form">
                <div class="input-wrapper">
                    <div class="icon-box-super">
                        <i class="fas fa-key"></i>
                    </div>
                    <input type="password" name="super_key" id="super_key" placeholder="CODE D'ACCÈS" required>
                    <i class="fas fa-eye-slash toggle-eye" onclick="toggleView()"></i>
                </div>
                <button type="submit" class="btn-confirm">ACCÉDER</button>
            </form>

            <div class="card-footer-super">
                <p class="security-note">
                    <i class="fas fa-lock"></i> Connexion sécurisée
                </p>
            </div>
        </div>
    </div>

    <script>
        function toggleView() {
            const input = document.getElementById('super_key');
            const icon = document.querySelector('.toggle-eye');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>
</body>

</html>
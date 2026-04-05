<?php
session_start();

// Si déjà autorisé, on redirige vers la page d'édition (par exemple edit_data.php)
if (isset($_SESSION['edit_authorized']) && $_SESSION['edit_authorized'] === true) {
    header('Location: ../edit/manage_voters.php'); // Redirection vers la nouvelle page de gestion des votants
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès Sécurisé - Édition</title>
    <link rel="stylesheet" href="../sup-admin/style_super.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="danger-bg">
        <div class="background-overlay"></div>

        <div class="super-card">
            <div class="card-header-icons">
                <a href="../sup-admin/super_admin_login.php" class="home-icon" title="Retour">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="danger-indicator">
                    <i class="fas fa-edit"></i> MODE ÉDITION
                </div>
            </div>

            <img src="../images/cei_log.jpeg" alt="Logo CEI" class="logo-super">

            <h2>AUTORISATION REQUISE</h2>

            <div class="warning-badge">
                <i class="fas fa-shield-virus"></i> ZONE PROTÉGÉE <i class="fas fa-shield-virus"></i>
                <p>Veuillez entrer le code d'accès édition</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div style="background: rgba(220, 20, 20, 0.2); color: #ff6666; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1px solid rgba(220, 20, 20, 0.4);">
                    <i class="fas fa-times-circle"></i> Code d'accès invalide
                </div>
            <?php endif; ?>

            <form action="process_edit_auth.php" method="POST" class="super-form">
                <div class="input-wrapper">
                    <div class="icon-box-super">
                        <i class="fas fa-unlock-alt"></i>
                    </div>
                    <input type="password" name="auth_code" placeholder="CODE D'AUTORISATION" required autofocus>
                </div>
                <button type="submit" class="btn-confirm">VÉRIFIER L'ACCÈS</button>
            </form>

            <div class="card-footer-super">
                <p class="security-note"><i class="fas fa-user-secret"></i> Session tracée par le Super-Admin</p>
            </div>
        </div>
    </div>
</body>
</html>
<?php
require_once 'db_connect.php';

// Charger la configuration pour vérifier le mode maintenance
$maintenance_mode = false;
try {
    $stmt = $pdo->prepare("SELECT config_value FROM system_config WHERE config_key = 'maintenance_mode'");
    $stmt->execute();
    $maintenance_mode = ($stmt->fetchColumn() === '1');
} catch (PDOException $e) {
    // En cas d'erreur DB, on laisse le site accessible par défaut
    $maintenance_mode = false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Élections Présidentielles AGE - IAM</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <main class="hero-section">
        <div class="overlay"></div>

        <header class="top-bar">
            <img src="images/cei_log.jpeg" alt="Logo CEI" class="logo-left" style="cursor: pointer;">
            <div class="title-container">
                <h1>ÉLECTIONS PRÉSIDENTIELLES DE L'ASSEMBLÉE GÉNÉRALE DES ÉTUDIANTS</h1>
            </div>
            <img src="images/agelog.jpeg" alt="Logo AGE" class="logo-right">
        </header>

        <section class="main-buttons">
            <?php if ($maintenance_mode): ?>
                <a href="javascript:void(0)" class="btn btn-vote" onclick="alert('🚧 SYSTÈME EN MAINTENANCE\n\nLa Commission Électorale effectue actuellement des mises à jour techniques. L\'accès au vote est temporairement suspendu. Veuillez réessayer plus tard.')">
                    JE VEUX VOTER
                </a>
            <?php else: ?>
                <a href="vote.php" class="btn btn-vote">JE VEUX VOTER</a>
            <?php endif; ?>
            
            <div class="stats-wrapper">
                <a href="resultat.php" class="btn btn-stats">VOIR STATISTIQUE</a>
                <?php 
                    $notif_count = 1; // Exemple de variable venant de ta base de données
                    if($notif_count > 0): 
                ?>
                    <div class="notification-badge">
                        <i class="fas fa-bell"></i>
                        <span class="count"><?php echo $notif_count; ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <div class="social-side">
            <span>Abonnez-vous au page officiel</span>
            <div class="social-icons">
                <a href="https://wa.me/+221776983966" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.instagram.com/groupeiam/?hl=fr " target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://www.linkedin.com/school/groupe-institut-africain-de-management/?originalSubdomain=sn"><i class="fab fa-linkedin"></i></a>
                <a href="https://twitter.com/groupeiam?lang=fr " target="_blank"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <div class="flag-year-side">
            <img src="images/flag-sn.jpg" alt="Flag Senegal" class="flag-sn">
            <p class="year">2026 - 2027</p>
        </div>
    </main>

    <footer class="main-footer">
        <div class="footer-left">
            <a href="admin/admin_login.php" class="admin-btn">
                <i class="fas fa-user-shield"></i> Admin
            </a>
            <p>© 2026 Commission Électorale Indépendante</p>
        </div>
        
        <div class="footer-center">
            <img src="images/iam_log.jpg" alt="Groupe IAM" class="footer-logo">
            <p>Visitez le site officiel du Groupe IAM</p>
            <a href="https://www.groupeiam.com/" target="_blank" class="dev-contact">Visiter le site</a>
        </div>

        <div class="footer-right">
            <p><i class="fas fa-headset"></i> Service client</p>
            <p><i class="fas fa-phone"></i> <a href="tel:(00)221338693636">(00) 221 33 869 36 36</a></p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:info@groupeiam.com">info@groupeiam.com</a></p>
        </div>

        <div class="footer-contact">
            <a href="developer-contact.html" class="dev-contact">Contact Développeur</a>
        </div>
    </footer>

    <script>
        // Accès secret au panneau Super-Admin via un triple clic sur le logo CEI
        let logoClicks = 0;
        let clickTimer;

        document.querySelector('.logo-left').addEventListener('click', function() {
            logoClicks++;
            clearTimeout(clickTimer);
            
            if (logoClicks === 3) {
                window.location.href = 'sup-admin/super_admin_login.php';
            }
            
            clickTimer = setTimeout(() => {
                logoClicks = 0;
            }, 1000); // Réinitialise le compteur après 1 seconde sans clic
        });
    </script>
</body>
</html>
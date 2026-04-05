<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vote Confirmé | IAM</title>
    <link rel="stylesheet" href="style_confirmation.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="confirm-bg">
        <div class="confirm-card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>

            <h1>MERCI POUR VOTRE VOTE !</h1>
            
            <div class="info-message">
                <p>Votre bulletin a été enregistré avec succès dans le système de la <strong>CEI</strong>.</p>
                <hr>
                <p class="warning-text">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Conformément au règlement électoral, vous ne pouvez plus voter pour cette année scolaire <strong>2026 - 2027</strong>.
                </p>
            </div>

            <div class="footer-note">
                <p>Vous allez être déconnecté automatiquement...</p>
                <a href="logout.php" class="btn-exit">RETOURNER À L'ACCUEIL</a>
            </div>
        </div>
    </div>

    <script>
        // Redirection automatique après 10 secondes pour libérer le poste de vote
        setTimeout(function(){
            window.location.href = 'logout.php';
        }, 10000);
    </script>
</body>
</html>
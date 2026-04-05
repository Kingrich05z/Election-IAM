<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['electeur_id'])) {
    header('Location: connexion.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Enregistré - Élections Présidentielles AGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #1a5c2e;
            --accent-green: #8db542;
            --light-green: #b4cc42;
            --dark-bg: #0a1411;
            --text-primary: rgba(255, 255, 255, 0.95);
            --text-secondary: rgba(255, 255, 255, 0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-bg) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .success-container {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.3) 0%, rgba(10, 20, 17, 0.4) 100%);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 20px;
            padding: 50px;
            max-width: 500px;
            width: 100%;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            text-align: center;
            animation: slideDown 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--accent-green) 0%, var(--light-green) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 2.5rem;
            color: var(--primary-green);
            animation: scaleCheck 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes scaleCheck {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
            }
        }

        h1 {
            color: var(--light-green);
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .success-message {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .voter-info {
            background: rgba(141, 181, 66, 0.1);
            border: 1px solid rgba(141, 181, 66, 0.2);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 30px;
            text-align: left;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .info-item:not(:last-child) {
            border-bottom: 1px solid rgba(141, 181, 66, 0.1);
        }

        .info-label {
            font-weight: 600;
            color: var(--text-primary);
        }

        .info-value {
            color: var(--accent-green);
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            width: 100%;
        }

        .btn {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-green) 0%, var(--light-green) 100%);
            color: var(--primary-green);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(141, 181, 66, 0.3);
        }

        .btn-secondary {
            background: rgba(141, 181, 66, 0.1);
            border: 1px solid rgba(141, 181, 66, 0.3);
            color: var(--accent-green);
        }

        .btn-secondary:hover {
            background: rgba(141, 181, 66, 0.2);
            border-color: rgba(141, 181, 66, 0.6);
        }

        @media (max-width: 480px) {
            .success-container {
                padding: 30px 20px;
            }

            .success-icon {
                width: 70px;
                height: 70px;
                font-size: 2rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>

        <h1>Vote Enregistré!</h1>

        <p class="success-message">
            Merci d'avoir participé aux élections présidentielles de l'AGE 2026. Votre vote a été enregistré avec succès.
        </p>

        <div class="voter-info">
            <div class="info-item">
                <span class="info-label">Nom & Prénom:</span>
                <span class="info-value"><?php echo htmlspecialchars($_SESSION['nom_prenom']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Code Étudiant:</span>
                <span class="info-value"><?php echo htmlspecialchars($_SESSION['code_etudiant']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Heure du vote:</span>
                <span class="info-value"><?php echo htmlspecialchars($_SESSION['heure_du_vote'] ?? date('H:i:s')); ?></span>
            </div>
        </div>

        <div class="action-buttons">
            <button class="btn btn-primary" onclick="viewResults()">
                <i class="fas fa-chart-bar"></i> Voir Résultats
            </button>
            <button class="btn btn-secondary" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i> Quitter
            </button>
        </div>
    </div>

    <script>
        function viewResults() {
            window.location.href = 'resultat.php';
        }

        function logout() {
            window.location.href = 'process_logout.php';
        }
    </script>
</body>
</html>

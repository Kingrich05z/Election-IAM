<?php

session_start();

// Headers de sécurité
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue | IAM Elections</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-green: #1a5c2e;
            --accent-green: #8db542;
            --light-green: #b4cc42;
            --text-white: #ffffff;
            --text-light: rgba(255, 255, 255, 0.7);
            --dark-bg: #0a1411;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../images/Iam%20arr.jpg') no-repeat center center/cover;
            background-attachment: fixed;
            color: var(--text-white);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.87) 0%, rgba(10, 20, 17, 0.92) 100%);
            pointer-events: none;
            z-index: -1;
        }

        .welcome-container {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.95) 0%, rgba(37, 56, 88, 0.95) 100%);
            border: 2px solid rgba(141, 181, 66, 0.4);
            border-radius: 25px;
            padding: 50px 40px;
            max-width: 650px;
            width: 100%;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.7);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-header {
            margin-bottom: 30px;
        }

        .welcome-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--accent-green), var(--light-green));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 25px;
            box-shadow: 0 10px 30px rgba(141, 181, 66, 0.4);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .welcome-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 15px;
            background: linear-gradient(to right, var(--accent-green), var(--light-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
        }

        .welcome-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 40px;
            font-weight: 300;
        }

        .welcome-content {
            text-align: left;
            background: rgba(141, 181, 66, 0.1);
            border-left: 4px solid var(--accent-green);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .welcome-content h3 {
            color: var(--accent-green);
            font-size: 1.1rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-content ul {
            list-style: none;
            padding-left: 0;
        }

        .welcome-content li {
            padding: 10px 0;
            padding-left: 25px;
            position: relative;
            color: var(--text-light);
            line-height: 1.6;
        }

        .welcome-content li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-green);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .info-box {
            background: rgba(220, 20, 20, 0.1);
            border: 1px solid rgba(220, 20, 20, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .info-box i {
            color: #ff6666;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .info-box p {
            font-size: 0.95rem;
            color: var(--text-light);
            line-height: 1.6;
        }

        .welcome-footer {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-welcome {
            flex: 1;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-primary {
            background: linear-gradient(to right, var(--accent-green), var(--light-green));
            color: var(--primary-green);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(141, 181, 66, 0.4);
        }

        .btn-secondary {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
            border: 2px solid rgba(141, 181, 66, 0.5);
        }

        .btn-secondary:hover {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.8);
            transform: translateY(-2px);
        }

        .signature {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(141, 181, 66, 0.2);
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .signature-logo {
            height: 30px;
            margin-bottom: 10px;
        }

        @media (max-width: 600px) {
            .welcome-container {
                padding: 35px 25px;
            }

            .welcome-title {
                font-size: 1.8rem;
            }

            .welcome-subtitle {
                font-size: 1rem;
            }

            .welcome-footer {
                flex-direction: column;
            }

            .btn-welcome {
                width: 100%;
            }

            .welcome-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-header">
            <div class="welcome-icon">
                <i class="fas fa-crown"></i>
            </div>
            <h1 class="welcome-title">Bienvenue, Mr/Mme le(a) Président(e)</h1>
            <p class="welcome-subtitle">Élections Présidentielles IAM 2026-2027</p>
        </div>

        <div class="welcome-content">
            <h3>
                <i class="fas fa-shield-alt"></i>
                Panneau de contrôle super sécurisé
            </h3>
            <ul>
                <li>Surveillance en direct des votes</li>
                <li>Historique complet de toutes les actions</li>
                <li>Gestion des administrateurs</li>
                <li>Publication officielle des résultats</li>
                <li>Contrôle et blocage des votes si nécessaire</li>
            </ul>
        </div>

        <div class="info-box">
            <i class="fas fa-exclamation-circle"></i>
            <p><strong>Zone très sécurisée :</strong> Toutes les actions sont enregistrées et tracées. Les captures d'écran sont désactivées. Accès réservé au super-administrateur uniquement.</p>
        </div>

        <div class="welcome-footer">
            <a href="super_dashboard.php" class="btn-welcome btn-primary">
                <i class="fas fa-arrow-right"></i>
                Accéder au panneau
            </a>
            <button class="btn-welcome btn-secondary" onclick="window.location.href='../index.php'">
                <i class="fas fa-home"></i>
                Retour à l'accueil
            </button>
        </div>

        <div class="signature">
            <img src="../images/cei_log.jpeg" alt="CEI Logo" class="signature-logo">
            <p>Commission Électorale Indépendante (CEI) - IAM</p>
            <p>Élections 2026 - 2027</p>
        </div>
    </div>

    <script>
        // Marquer que l'utilisateur a vu le message de bienvenue
        setTimeout(() => {
            sessionStorage.setItem('presidentWelcomeSeen', 'true');
        }, 2000);

        // Animation de clignotement pour attirer l'attention
        document.addEventListener('DOMContentLoaded', () => {
            const icon = document.querySelector('.welcome-icon');
            setTimeout(() => {
                icon.style.animation = 'none';
            }, 6000);
        });
    </script>
</body>
</html>

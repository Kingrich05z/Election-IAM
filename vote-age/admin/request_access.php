<?php
// Page de demande de code d'accès
// Utilise un système JSON pour maintenant, à migrer vers MySQL plus tard
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Code d'Accès | CEI - IAM</title>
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

        .request-container {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.95) 0%, rgba(37, 56, 88, 0.95) 100%);
            border: 2px solid rgba(141, 181, 66, 0.4);
            border-radius: 20px;
            padding: 45px 40px;
            max-width: 600px;
            width: 100%;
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

        .request-header {
            margin-bottom: 35px;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--accent-green), var(--light-green));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(141, 181, 66, 0.4);
        }

        .request-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            background: linear-gradient(to right, var(--accent-green), var(--light-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
        }

        .request-header p {
            text-align: center;
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--accent-green);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(141, 181, 66, 0.3);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .input-wrapper:focus-within {
            background: rgba(141, 181, 66, 0.1);
            border-color: rgba(141, 181, 66, 0.8);
            box-shadow: 0 0 20px rgba(141, 181, 66, 0.2);
        }

        .input-icon {
            padding: 0 15px;
            color: var(--accent-green);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .input-wrapper input,
        .input-wrapper textarea {
            flex: 1;
            border: none;
            background: transparent;
            padding: 12px 15px;
            color: var(--text-white);
            outline: none;
            font-family: inherit;
            font-size: 0.95rem;
        }

        .input-wrapper input::placeholder,
        .input-wrapper textarea::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .input-wrapper input:focus,
        .input-wrapper textarea:focus {
            background: rgba(141, 181, 66, 0.05);
        }

        .input-wrapper textarea {
            resize: vertical;
            min-height: 100px;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .character-count {
            font-size: 0.75rem;
            color: var(--text-light);
            margin-top: 5px;
            text-align: right;
        }

        .info-box {
            background: rgba(141, 181, 66, 0.1);
            border-left: 4px solid var(--accent-green);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 0.85rem;
            color: var(--text-light);
            line-height: 1.6;
        }

        .info-box i {
            color: var(--accent-green);
            margin-right: 8px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-submit {
            background: linear-gradient(to right, var(--accent-green), var(--light-green));
            color: var(--primary-green);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(141, 181, 66, 0.4);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-back {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
            border: 2px solid rgba(141, 181, 66, 0.5);
        }

        .btn-back:hover {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.8);
            transform: translateY(-2px);
        }

        .success-message {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.95) 0%, rgba(37, 56, 88, 0.95) 100%);
            border: 2px solid rgba(141, 181, 66, 0.4);
            border-radius: 20px;
            padding: 45px 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.7);
            animation: slideUp 0.6s ease-out;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--accent-green), var(--light-green));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            margin: 0 auto 25px;
            box-shadow: 0 10px 40px rgba(141, 181, 66, 0.5);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .success-icon i {
            color: var(--primary-green);
        }

        .success-message h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--accent-green);
        }

        .success-message p {
            color: var(--text-light);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .code-display {
            background: rgba(141, 181, 66, 0.1);
            border: 2px dashed rgba(141, 181, 66, 0.5);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--light-green);
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        @media (max-width: 600px) {
            .request-container, .success-message {
                padding: 30px 25px;
                border-radius: 16px;
            }

            .request-header h1 {
                font-size: 1.4rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .success-icon {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <?php
    // Vérifier si c'est après une soumission réussie
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['success'])) {
        // Générer un code de confirmation temporaire
        $confirmation_code = strtoupper(substr(md5(time() . rand()), 0, 8));
        ?>
        <div class="success-message">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2>Demande enregistrée !</h2>
            <p>Votre demande de code d'accès a été envoyée au super-administrateur.</p>
            <p>Vous recevrez un code d'accès dans les meilleurs délais.</p>
            <div class="code-display">DEMANDE #<?php echo $confirmation_code; ?></div>
            <p style="font-size: 0.85rem; margin-top: 15px;">Conservez cette référence pour vos dossiers</p>
            <div class="btn-group">
                <a href="../index.php" class="btn btn-submit">
                    <i class="fas fa-home"></i> Accueil
                </a>
                <a href="admin_login.php" class="btn btn-back" style="margin-left: 12px;">
                    <i class="fas fa-arrow-left"></i> Retour login
                </a>
            </div>
        </div>
        <?php
    } else {
        // Afficher le formulaire
        ?>
        <div class="request-container">
            <div class="request-header">
                <div class="header-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h1>Demander un accès</h1>
                <p>Remplissez ce formulaire pour demander un code d'accès aux élections</p>
            </div>

            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                Un administrateur examinera votre demande et vous enverra un code d'accès par email.
            </div>

            <?php if (isset($_GET['error']) && $_GET['error'] === 'already_voted_request_denied'): ?>
                <div class="info-box" style="background: rgba(220, 20, 20, 0.15); border-left-color: #ff6666; color: #ff9999;">
                    <i class="fas fa-ban"></i>
                    <strong>DEMANDE REJETÉE :</strong> Vous avez déjà participé au scrutin en tant qu'électeur. 
                    Selon l'Article 4 du règlement de la CEI, un électeur ayant déjà voté ne peut pas obtenir de privilèges administratifs pour la même session électorale.
                </div>
            <?php endif; ?>

            <form action="submit_access_request.php" method="POST" id="accessForm">
                <div class="form-group">
                    <label class="form-label">Nom complet *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="full_name" placeholder="Votre nom complet" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" placeholder="votre.email@exemple.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Numéro d'étudiant *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-id-card input-icon"></i>
                        <input type="text" name="student_id" placeholder="Ex: L2024001" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" name="phone" placeholder="+221 7X XXX XXXX" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Raison de la demande *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-comment input-icon" style="align-self: flex-start; padding-top: 15px;"></i>
                        <textarea name="reason" placeholder="Expliquez pourquoi vous avez besoin d'un code d'accès..." required></textarea>
                    </div>
                    <div class="character-count">
                        <span id="charCount">0</span>/500 caractères
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-paper-plane"></i> Envoyer la demande
                    </button>
                    <a href="admin_login.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </form>
        </div>

        <script>
            // Compteur de caractères
            document.querySelector('[name="reason"]').addEventListener('input', function() {
                document.getElementById('charCount').textContent = this.value.length;
            });

            // Validation du formulaire
            document.getElementById('accessForm').addEventListener('submit', function(e) {
                const reason = document.querySelector('[name="reason"]').value.trim();
                if (reason.length < 10) {
                    e.preventDefault();
                    alert('Veuillez fournir une raison d\'au moins 10 caractères');
                    return false;
                }
            });
        </script>
        <?php
    }
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer Votant | CEI - Commission Électorale Indépendante</title>
    <link rel="stylesheet" href="style_votants.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php
    session_start();
    
    // Vérifier l'accès édition
    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        header("Location: ../edit_auth.php");
        exit();
    }
    ?>

    <div class="form-container">
        <header class="form-header">
            <a href="../page_dedit.php" class="back-btn" title="Retour">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1><i class="fas fa-trash-alt"></i> Supprimer un Votant</h1>
            <p class="subtitle">Supprimer définitivement un étudiant de la liste électorale</p>
        </header>

        <div class="form-card">
            <div class="voters-list">
                <!-- Les votants seront chargés dynamiquement ici -->
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucun votant trouvé</p>
                    <small>Aucun votant n'a été enregistré pour le moment</small>
                </div>

                <!-- Exemple de structure de votant -->
                <!-- 
                <div class="voter-item">
                    <div class="voter-info">
                        <strong>Nom Complet</strong>
                        <span>Code: IAM-2024-001</span>
                        <small>Licence</small>
                    </div>
                    <button class="btn-delete-voter" onclick="confirmDelete('code')">
                        <i class="fas fa-trash-alt"></i> Supprimer
                    </button>
                </div>
                -->
            </div>

            <div class="alternative-delete">
                <h3><i class="fas fa-search"></i> Ou supprimer par code</h3>
                <form action="process_delete_votant.php" method="POST" onsubmit="return confirmAction()">
                    <input 
                        type="text" 
                        name="code_to_delete" 
                        placeholder="Entrez le code étudiant (EX: IAM-2024-001)" 
                        class="form-input" 
                        required>
                    <button type="submit" class="btn-delete-confirm">
                        <i class="fas fa-exclamation-circle"></i> Supprimer Définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>

    <style>
        .voters-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--text-secondary);
            margin-bottom: 15px;
            opacity: 0.5;
            display: block;
        }

        .empty-state p {
            font-size: 1.1rem;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .voter-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .voter-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .voter-info {
            flex: 1;
            text-align: left;
        }

        .voter-info strong {
            display: block;
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 3px;
        }

        .voter-info span {
            display: block;
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .voter-info small {
            display: block;
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .btn-delete-voter {
            padding: 8px 16px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-delete-voter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
        }

        .alternative-delete {
            margin-top: 20px;
        }

        .alternative-delete h3 {
            color: var(--text-primary);
            font-size: 1rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alternative-delete h3 i {
            color: var(--accent-primary);
        }

        .alternative-delete form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-delete-confirm {
            padding: 12px 20px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-delete-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.4);
        }
    </style>

    <script>
        function confirmDelete(code) {
            return confirm("⚠️ ATTENTION: La suppression du votant " + code + " est irréversible!\n\nConfirmer la suppression?");
        }

        function confirmAction() {
            const code = document.querySelector('input[name="code_to_delete"]').value.trim();
            if (!code) {
                alert('❌ Veuillez entrer un code étudiant!');
                return false;
            }
            return confirm("⚠️ ATTENTION: La suppression d'un votant est IRRÉVERSIBLE!\n\nCode: " + code + "\n\nConfirmer la suppression?");
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer Candidat | CEI - Commission Électorale Indépendante</title>
    <link rel="stylesheet" href="style_forms.css">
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

    // Charger les candidats depuis le fichier de données
    // À implémenter selon votre structure de données
    ?>

    <div class="form-container">
        <header class="form-header">
            <a href="../page_dedit.php" class="back-btn" title="Retour">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1><i class="fas fa-trash-alt"></i> Supprimer un Candidat</h1>
            <p class="subtitle">Sélectionnez un candidat à supprimer</p>
        </header>

        <div class="form-card">
            <div class="candidates-list">
                <!-- Les candidats seront chargés dynamiquement ici -->
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Aucun candidat trouvé</p>
                    <small>Aucun candidat n'a été enregistré pour le moment</small>
                </div>

                <!-- Exemple de structure de candidat -->
                <!-- 
                <div class="candidate-item">
                    <div class="cand-logo">
                        <img src="path/to/logo.png" alt="Logo">
                    </div>
                    <div class="cand-info">
                        <strong>Nom du Parti</strong>
                        <span>Nom du Candidat</span>
                    </div>
                    <button class="btn-delete-cand" onclick="confirmDelete(id)">
                        <i class="fas fa-trash-alt"></i> Supprimer
                    </button>
                </div>
                -->
            </div>
        </div>
    </div>

    <style>
        .candidates-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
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

        .candidate-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .candidate-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .cand-logo {
            width: 60px;
            height: 60px;
            background: rgba(141, 181, 66, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .cand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cand-info {
            flex: 1;
            min-width: 0;
        }

        .cand-info strong {
            display: block;
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 3px;
        }

        .cand-info span {
            display: block;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .btn-delete-cand {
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

        .btn-delete-cand:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
        }

        .btn-delete-cand i {
            font-size: 0.95rem;
        }
    </style>

    <script>
        function confirmDelete(id) {
            if (confirm("⚠️ ATTENTION: La suppression d'un candidat est irréversible!\nToutes ses données et ses voix seront définitivement supprimées.\n\nConfirmer la suppression?")) {
                // À implémenter selon votre système
                // window.location.href = 'process_delete_candidat.php?id=' + id;
            }
        }
    </script>
</body>
</html>

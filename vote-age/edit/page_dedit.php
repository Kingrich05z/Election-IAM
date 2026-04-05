<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Données | CEI - Commission Électorale Indépendante</title>
    <link rel="stylesheet" href="style_dedit.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php
    session_start();
    
    // Vérifier l'accès édition
    if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
        header("Location: ../sup-admin/edit_auth.php");
        exit();
    }
    ?>

    <div class="dedit-container">
        <a href="../sup-admin/super_edit_config.php" class="home-btn-dedit" title="Configuration système">
            <i class="fas fa-cog"></i>
        </a>

        <div class="dedit-header">
            <h1><i class="fas fa-edit"></i> Gestion des Données</h1>
            <p>Gérez les candidats et les votants</p>
        </div>

        <div class="dedit-grid">
            <!-- Gestion des Candidats -->
            <div class="dedit-section">
                <div class="section-header">
                    <i class="fas fa-users"></i>
                    <h2>Candidats</h2>
                </div>

                <button class="dedit-btn primary" onclick="location.href='candidature/ajout-de-candidat.php'">
                    <i class="fas fa-user-plus"></i>
                    AJOUTER UN CANDIDAT
                </button>

                <button class="dedit-btn secondary" onclick="location.href='manage_candidates.php'">
                    <i class="fas fa-trash-alt"></i>
                    SUPPRIMER UN CANDIDAT
                </button>
            </div>

            <!-- Gestion des Votants -->
            <div class="dedit-section">
                <div class="section-header">
                    <i class="fas fa-ballot"></i>
                    <h2>Votants</h2>
                </div>

                <button class="dedit-btn primary" onclick="location.href='votant/ajout-votant.php'">
                    <i class="fas fa-user-check"></i>
                    AJOUTER DES VOTANTS
                </button>

                <button class="dedit-btn secondary" onclick="location.href='manage_voters.php'">
                    <i class="fas fa-user-slash"></i>
                    SUPPRIMER DES VOTANTS
                </button>
            </div>
        </div>
    </div>

</body>
</html>
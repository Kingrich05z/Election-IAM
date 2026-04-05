<?php
session_start();
require_once '../../db_connect.php';
require_once '../../sup-admin/functions.php';

// Vérifier l'autorisation d'édition
if (!isset($_SESSION['edit_authorized']) || $_SESSION['edit_authorized'] !== true) {
    header('Location: ../../sup-admin/edit_auth.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = isset($_POST['code_etudiant']) ? trim($_POST['code_etudiant']) : '';
    $nom = isset($_POST['nom_prenom']) ? trim($_POST['nom_prenom']) : '';
    $niveau = isset($_POST['niveau']) ? trim($_POST['niveau']) : '';

    if (!empty($code) && !empty($nom) && !empty($niveau)) {
        $result = addVoter($code, $nom, $niveau);
        if ($result['success']) {
            $message = $result['message'];
        } else {
            $error = $result['message'];
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Votant | Mode Édition</title>
    <link rel="stylesheet" href="../../sup-admin/style_super_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .edit-container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .edit-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        .edit-title {
            color: var(--light-green);
            font-size: 1.8rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(141, 181, 66, 0.2);
            padding-bottom: 15px;
        }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: white; }
        input, select {
            width: 100%;
            padding: 12px;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(141, 181, 66, 0.4);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
        }
        select option { background: #1a5c2e; color: white; }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--accent-green) 0%, var(--light-green) 100%);
            color: var(--primary-green);
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            margin-top: 20px;
        }
        .alert { padding: 15px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; }
        .message { background: rgba(40, 167, 69, 0.2); border: 1px solid #28a745; color: #71dd8a; }
        .error { background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545; color: #ff858d; }
    </style>
</head>
<body>
    <div class="edit-container">
        <div style="margin-bottom: 20px;">
            <a href="../page_dedit.php" style="color: var(--accent-green); text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Retour à la gestion
            </a>
        </div>

        <div class="edit-card">
            <h1 class="edit-title"><i class="fas fa-user-plus"></i> Ajouter un Votant</h1>

            <?php if ($message): ?>
                <div class="alert message"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form action="ajout-votant.php" method="POST">
                <div class="form-group">
                    <label for="code_etudiant">Code Étudiant / Identifiant</label>
                    <input type="text" id="code_etudiant" name="code_etudiant" placeholder="Ex: 22XX35" required>
                </div>

                <div class="form-group">
                    <label for="nom_prenom">Nom & Prénom</label>
                    <input type="text" id="nom_prenom" name="nom_prenom" placeholder="Ex: Cheikh Kébé" required>
                </div>

                <div class="form-group">
                    <label for="niveau">Catégorie / Niveau</label>
                    <select id="niveau" name="niveau" required>
                        <option value="" disabled selected>Sélectionner la catégorie</option>
                        <option value="Licence">Licence</option>
                        <option value="Master">Master</option>
                        <option value="Administration">Administration</option>
                    </select>
                    <p style="font-size: 0.8rem; color: var(--accent-green); margin-top: 5px;">
                        <i class="fas fa-info-circle"></i> Les membres de l'Administration disposent d'un poids de vote x2.
                    </p>
                </div>

                <button type="submit" class="btn-submit">ENREGISTRER L'ÉLECTEUR</button>
            </form>
        </div>
    </div>
</body>
</html>
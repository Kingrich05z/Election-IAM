<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout Candidat | CEI - Commission Électorale Indépendante</title>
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
    ?>

    <div class="form-container">
        <header class="form-header">
            <a href="../page_dedit.php" class="back-btn" title="Retour">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1><i class="fas fa-user-plus"></i> Ajouter un Candidat</h1>
            <p class="subtitle">Remplissez tous les champs correctement</p>
        </header>

        <div class="form-card">
            <form action="process_candidat.php" method="POST" enctype="multipart/form-data" id="formCandidat">
                
                <!-- Section Logo -->
                <div class="form-section">
                    <label class="section-title"><i class="fas fa-image"></i> Logo du Parti</label>
                    <div class="logo-upload-container">
                        <div class="logo-preview" id="logoPreview">
                            <i class="fas fa-image"></i>
                            <p>Logo non sélectionné</p>
                        </div>
                        <input type="file" id="logo_parti" name="logo_parti" accept="image/*" hidden>
                        <button type="button" class="btn-upload" onclick="document.getElementById('logo_parti').click()">
                            <i class="fas fa-cloud-upload-alt"></i> Sélectionner Logo
                        </button>
                    </div>
                </div>

                <!-- Section Infos Parti -->
                <div class="form-section">
                    <label class="section-title"><i class="fas fa-info-circle"></i> Informations du Parti</label>
                    <input 
                        type="text" 
                        name="nom_parti" 
                        placeholder="Nom du parti" 
                        class="form-input" 
                        required>
                    <input 
                        type="text" 
                        name="nom_candidat" 
                        placeholder="Nom du candidat" 
                        class="form-input" 
                        required>
                </div>

                <!-- Section Couleur -->
                <div class="form-section">
                    <label class="section-title"><i class="fas fa-palette"></i> Couleur du Parti</label>
                    <div class="color-picker-group">
                        <input type="color" name="couleur_parti" id="couleur_parti" class="color-input" value="#1a5c2e">
                        <span class="color-label">Choisir une couleur</span>
                    </div>
                </div>

                <!-- Section Biographie -->
                <div class="form-section">
                    <label class="section-title"><i class="fas fa-file-alt"></i> Biographie</label>
                    <textarea 
                        name="biographie" 
                        id="biographie"
                        placeholder="Entrez la biographie du candidat..." 
                        class="form-textarea"
                        rows="5"></textarea>
                </div>

                <!-- Section Programme PDF -->
                <div class="form-section">
                    <label class="section-title"><i class="fas fa-file-pdf"></i> Programme (PDF)</label>
                    <div class="pdf-upload-container">
                        <input type="file" id="programme" name="programme" accept=".pdf" hidden>
                        <div class="pdf-zone" onclick="document.getElementById('programme').click()">
                            <i class="fas fa-file-pdf"></i>
                            <p id="pdfName">Aucun fichier sélectionné</p>
                            <small>Cliquez pour sélectionner un PDF</small>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="form-actions">
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-redo"></i> Réinitialiser
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Enregistrer le Candidat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Prévisualisation du logo
        document.getElementById('logo_parti').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('logoPreview').innerHTML = 
                        '<img src="' + event.target.result + '" alt="Logo">';
                };
                reader.readAsDataURL(file);
            }
        });

        // Affichage du nom du PDF
        document.getElementById('programme').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('pdfName').textContent = file.name;
            }
        });

        // Validation du formulaire
        document.getElementById('formCandidat').addEventListener('submit', function(e) {
            const nomParti = document.querySelector('input[name="nom_parti"]').value.trim();
            const nomCandidat = document.querySelector('input[name="nom_candidat"]').value.trim();
            
            if (!nomParti || !nomCandidat) {
                e.preventDefault();
                alert('❌ Veuillez remplir tous les champs obligatoires!');
                return false;
            }
        });
    </script>
</body>
</html>
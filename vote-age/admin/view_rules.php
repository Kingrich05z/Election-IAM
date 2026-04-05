<?php
/**
 * Affichage des règlements de la CEI
 * Page accessible par les administrateurs
 */

session_start();

// Optionnel: vérifier si l'admin est connecté
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: admin_login.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Règlements CEI - Commission Électorale Indépendante</title>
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
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-green) 0%, #0a1411 100%);
            color: white;
            min-height: 100vh;
        }

        .rules-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }

        .rules-header {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.4) 0%, rgba(141, 181, 66, 0.1) 100%);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
        }

        .rules-header h1 {
            font-size: 1.8rem;
            color: var(--light-green);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .close-btn {
            width: 45px;
            height: 45px;
            background: rgba(141, 181, 66, 0.2);
            border: 1px solid rgba(141, 181, 66, 0.4);
            color: var(--accent-green);
            border-radius: 10px;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.8);
            transform: rotate(90deg);
        }

        .rules-content {
            background: linear-gradient(135deg, rgba(26, 92, 46, 0.3) 0%, rgba(141, 181, 66, 0.1) 100%);
            border: 1px solid rgba(141, 181, 66, 0.3);
            border-radius: 15px;
            padding: 40px;
            backdrop-filter: blur(10px);
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
        }

        .rules-content h2 {
            color: var(--accent-green);
            font-size: 1.5rem;
            margin-top: 30px;
            margin-bottom: 20px;
            border-bottom: 2px solid rgba(141, 181, 66, 0.3);
            padding-bottom: 10px;
        }

        .rules-content h3 {
            color: var(--light-green);
            font-size: 1.1rem;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .rules-content p {
            margin-bottom: 15px;
            text-align: justify;
        }

        .rules-intro {
            background: rgba(141, 181, 66, 0.1);
            border-left: 4px solid var(--accent-green);
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        .rules-intro p {
            margin-bottom: 10px;
        }

        .rules-logo {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            color: var(--accent-green);
        }

        .actions-footer {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(141, 181, 66, 0.2);
        }

        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            background: rgba(141, 181, 66, 0.2);
            color: var(--accent-green);
            border: 1px solid rgba(141, 181, 66, 0.4);
        }

        .btn-back:hover {
            background: rgba(141, 181, 66, 0.3);
            border-color: rgba(141, 181, 66, 0.8);
        }

        .btn-print {
            background: linear-gradient(to right, var(--accent-green), var(--light-green));
            color: var(--primary-green);
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(141, 181, 66, 0.4);
        }

        @media print {
            .rules-header, .actions-footer {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .rules-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .rules-content {
                padding: 20px;
            }

            .rules-content h2 {
                font-size: 1.2rem;
            }

            .actions-footer {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="rules-container">
        <div class="rules-header">
            <h1>
                <i class="fas fa-gavel"></i>
                Règlements CEI
            </h1>
            <button class="close-btn" onclick="window.history.back()" title="Fermer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="rules-content">
            <div class="rules-logo">
                <i class="fas fa-balance-scale"></i>
            </div>

            <h1 style="text-align: center; color: var(--accent-green); margin-bottom: 30px; font-size: 1.8rem;">
                RÈGLEMENT INTÉRIEUR
                <br>
                DE LA COMMISSION ÉLECTORALE INDÉPENDANTE (CEI)
            </h1>

            <div class="rules-intro">
                <p><strong>L'élection de l'Assemblée Générale des Étudiants de l'IAM</strong></p>
                <p>
                    Dans le souci de garantir des élections libres, transparentes, équitables et démocratiques au sein de l'Institut Africain de Management (IAM), 
                    il est institué une Commission Électorale Indépendante (CEI) chargée de l'organisation et de la supervision des élections de l'Assemblée Générale des Étudiants.
                </p>
                <p>
                    Le présent règlement intérieur définit l'organisation, le fonctionnement, les attributions et les règles d'ontologiques de la CEI.
                </p>
            </div>

            <h2><i class="fas fa-list"></i> CHAPITRE I : DISPOSITIONS GÉNÉRALES</h2>

            <h3>Article 1 : Dénomination</h3>
            <p>
                Il est créé une structure dénommée Commission Électorale Indépendante (CEI) de l'Assemblée Générale des Étudiants de l'IAM.
            </p>

            <h3>Article 2 : Indépendance</h3>
            <p>
                La CEI est indépendante de toute liste, candidat, mouvement ou organisation étudiante participant aux élections.
            </p>

            <h3>Article 3 : Champ d'application</h3>
            <p>
                Le présent règlement s'applique à toutes les activités liées à l'organisation des élections de l'Assemblée Générale des Étudiants de l'IAM.
            </p>

            <h2><i class="fas fa-cogs"></i> CHAPITRE II : ORGANISATION ET FONCTIONNEMENT</h2>

            <h3>Article 4 : Composition</h3>
            <p>
                La CEI est composée d'un nombre impair de membres (minimum 5) nommés conjointement par le Directeur de l'IAM et les représentants des étudiants.
                Les membres doivent être des étudiants ou des personnels de l'IAM sans conflit d'intérêt.
            </p>

            <h3>Article 5 : Mandat</h3>
            <p>
                Le mandat des membres de la CEI est d'une durée de 12 mois. Il peut être renouvelable selon les dispositions du présent règlement.
            </p>

            <h3>Article 6 : Rôle du Président</h3>
            <p>
                Le Président de la CEI assure la coordination des activités, représente la commission auprès des instances compétentes et garantit l'application du présent règlement.
            </p>

            <h2><i class="fas fa-tasks"></i> CHAPITRE III : RESPONSABILITÉS ET ATTRIBUTIONS</h2>

            <h3>Article 7 : Attributions de la CEI</h3>
            <p>La CEI est responsable de :</p>
            <ul style="margin-left: 20px; margin-bottom: 15px;">
                <li>L'organisation matérielle et logistique des élections</li>
                <li>Le contrôle et la supervision du scrutin</li>
                <li>Le dépouillement des votes et la proclamation des résultats</li>
                <li>La gestion des réclamations et contentieux électoraux</li>
                <li>L'application stricte du présent règlement</li>
                <li>Le respect des principes de transparence et d'équité</li>
            </ul>

            <h3>Article 8 : Obligations des Membres</h3>
            <p>
                Les membres de la CEI s'engagent à respecter strictement les dispositions du présent règlement, à agir avec impartialité et à maintenir la confidentialité des informations sensibles.
            </p>

            <h2><i class="fas fa-ballot-check"></i> CHAPITRE IV : PROCESSUS ÉLECTORAL</h2>

            <h3>Article 9 : Calendrier Électoral</h3>
            <p>
                La CEI établit un calendrier électoral précis incluant les dates déterminantes du scrutin : ouverture des candidatures, fermeture, campagne électorale et dernier jour du vote.
            </p>

            <h3>Article 10 : Conditions de Participation</h3>
            <p>
                Tous les étudiants régulièrement inscrits à l'IAM, sans distinction, ont le droit de voter et de se présenter aux élections, sous réserve de satisfaire aux conditions prévues par le présent règlement.
            </p>

            <h2><i class="fas fa-shield-alt"></i> CHAPITRE V : SANCTIONS ET DISPOSITIONS FINALES</h2>

            <h3>Article 11 : Violations du Règlement</h3>
            <p>
                Les violations du présent règlement par tout candidat, électeur ou tiers peuvent entraîner des sanctions allant de l'avertissement à l'exclusion de l'élection.
            </p>

            <h3>Article 12 : Modification du Règlement</h3>
            <p>
                Le présent règlement ne peut être modifié que par une décision collective de la CEI, approuvée à la majorité des deux tiers de ses membres.
            </p>

            <h3>Article 13 : Entrée en Vigueur</h3>
            <p>
                Le présent règlement entre en vigueur dès sa publication et s'applique à toutes les élections de l'Assemblée Générale des Étudiants de l'IAM.
            </p>

            <div class="actions-footer">
                <button class="btn btn-back" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i> Retour
                </button>
                <button class="btn btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    <script>
        // Bloquer les actions de sécurité
        document.addEventListener('contextmenu', e => e.preventDefault());
    </script>
</body>
</html>

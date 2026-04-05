# 🗳️ Système d'Élection Présidentielle AGE - IAM

Bienvenue sur la plateforme officielle de la **Commission Électorale Indépendante (CEI)** du Groupe IAM. Ce système web robuste permet la gestion automatisée, le déroulement sécurisé et le suivi analytique des élections de l'Assemblée Générale des Étudiants.

## 🚀 Fonctionnalités Principales

### 🎓 Côté Électeur
*   **Authentification Multi-critères** : Connexion via Code Étudiant, Nom et Niveau d'études avec interface moderne.
*   **Pondération Intelligente** : Le système applique automatiquement les règles de la CEI (Le vote d'un membre de l'Administration compte pour **2 voix**, contre **1 voix** pour les étudiants).
*   **Processus de Vote Assisté** : Interface intuitive pour choisir son candidat.
*   **Anti-Fraude** : Système "Une personne, un vote" vérifié par base de données.
*   **Confinement de Session** : Une fois sur la page de vote, l'utilisateur est "verrouillé" sur la page pour garantir la finalisation du scrutin.
*   **Consultation des Programmes** : Accès direct aux fichiers PDF de candidature.
*   **Compte à Rebours** : Visualisation en temps réel du temps restant avant la clôture des bureaux.

### 👮 Côté Administrateur
*   **Gestion des Votants** : Ajout et suppression d'étudiants dans la liste électorale.
*   **Gestion des Candidats** : Ajout de candidats avec photo, biographie, couleur de parti et programme PDF.
*   **Tableau de Bord** : Visualisation simplifiée des statistiques de participation.
*   **Demandes d'Accès** : Système de requête pour obtenir un code d'accès administrateur.

### ⚡ Côté Super-Admin (Panneau de Contrôle)
*   **Accès Secret** : Porte dérobée activable par un triple-clic sur le logo CEI en page d'accueil.
*   **Contrôle du Scrutin** : Possibilité de bloquer ou débloquer les votes en temps réel.
*   **Intelligence Électorale** : 
    *   **Tie-Break Automatique** : En cas d'égalité parfaite entre les candidats de tête, le système propose le passage au **2ème tour** (réinitialisation automatique des votes et des statuts votants).
    *   **Publication Sécurisée** : Les résultats ne peuvent être publiés que si les votes sont bloqués et au minimum **1 heure après** la clôture officielle.
*   **Communication de Crise** : Publication et suppression d'annonces prioritaires visibles sur la page des résultats.
*   **Journal d'Activité (Logs)** : Système de "Live-Polling" pour suivre en direct chaque action (connexions, votes, alertes critiques).
*   **Archivage & Export** : Archivage des scrutins passés et export des données au format **Excel (CSV)**.
*   **Configuration Système** : Modification des dates, heures de fermeture et codes d'accès édition.

*   **Sécurité** : 
    *   Protection contre les injections SQL (Requêtes préparées).
    *   Headers de sécurité.
    *   Masquage du contenu au changement d'onglet (Blur effect).
    *   Désactivation du clic-droit et de la sélection sur les zones critiques.

## 📂 Structure du Projet

```text
vote-age/
├── admin/              # Espace Administrateur (Gestion quotidienne)
├── sup-admin/          # Espace Super-Admin (Contrôle total & Sécurité)
│   ├── .config/        # Fichiers de configuration persistants
│   └── .logs/          # Journal d'activité (activity.json)
├── edit/               # Interface de modification des données (Candidats/Votants)
├── css/                # Ressources graphiques (Thème Vert/Or IAM)
├── uploads/            # Dossier de stockage des logos et PDF
├── db_connect.php      # Point central de connexion MySQL
├── index.php           # Page d'accueil 
├── vote.php            # Interface de vote sécurisée
└── resultat.php        # Statistiques publiques en temps réel
```

## 🛡️ Sécurité & Confidentialité

*   **Triple Clic Secret** : Pour accéder au login Super-Admin, cliquez 3 fois rapidement sur le logo CEI en haut à gauche de l'accueil.
*   **Zone Rouge** : L'accès aux fichiers d'édition et à la configuration sensible requiert un code d'autorisation secondaire (`SET2026` par défaut).
*   **Traçabilité** : Chaque modification de configuration est signée par l'administrateur et horodatée.

---
*Développé par Ibrahima Harris Sonko - Commission Électorale Indépendante IAM*
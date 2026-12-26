# UrbanCare-Project
🏙️ UrbanCare — Plateforme Collaborative de Signalement Urbain

UrbanCare est une application web collaborative permettant aux citoyens de signaler des incidents urbains (voirie, éclairage public, propreté, dégradations, etc.), de les visualiser sur une carte interactive et de suivre leur prise en charge en temps réel par les agents et administrateurs municipaux.

✨ Fonctionnalités Principales

• Espace Citoyen : Création de compte, déclaration d'incidents avec photos et géolocalisation, suivi de l'état d'avancement des signalements et réception de notifications.
• Cartographie Interactive : Visualisation géographique de l'ensemble des signalements avec système de filtrage dynamique (catégorie, statut, zone).
• Espace Agent Municipal : Consultation des signalements assignés, mise à jour des statuts, ajout de commentaires et dépôt de preuves de résolution.
• Espace Administration : Tableau de bord statistique, gestion des comptes utilisateurs (rôles et accès) et administration des services municipaux.

🏗️ Architecture du Projet

Le projet suit une architecture modulaire découpée par fonctionnalités (membres/), appuyée par un noyau commun (shared/ et pages racines) :

UrbanCare/

├── assets/                 # Ressources globales (CSS, JS)

├── database/

   └── urbancare.sql       # Script de création de la base de données

├── includes/               # En-tête, pied de page et fonctions globales

├── membres/

   ├── membre1_auth/           # Authentification, inscription et gestion de profil
   
   ├── membre2_signalements/   # Création, modification et suivi des signalements
   
   ├── membre3_carte/          # Carte interactive et filtres des incidents
   
   ├── membre4_agent/          # Traitement des incidents, commentaires et affectation
   
   └── membre5_admin/          # Dashboard, statistiques, gestion utilisateurs et services

├── shared/

   ├── assets/             # Styles et scripts partagés entre modules
   
   ├── config/ 
      └── database.php    # Configuration de la connexion PDO
	  
   ├── includes/           # Composants UI et utilitaires communs
   
   └── notifications/      # Système d'envoi et d'affichage des notifications
   
├── uploads/

   ├── signalements/       # Photos des incidents déclarés
   
   └── resolutions/        # Photos des interventions terminées
   
└── *.php                   # Points d'entrée principaux (index, login, carte, admin, etc.)


👥 Répartition de l'Équipe


Membre	Module	Responsabilités
Membre 1

	membre1_auth	Inscription, connexion, gestion des sessions et édition du profil utilisateur
Membre 2

	membre2_signalements	Déclaration d'incidents, upload de photos, modification et suivi (mes_signalements)
Membre 3

	membre3_carte	Affichage cartographique des signalements et filtrage multicritère
Membre 4

	membre4_agent	Espace agent, traitement des dossiers, commentaires et affectation aux services
Membre 5

	membre5_admin	Tableau de bord analytique, gestion des utilisateurs et administration des services



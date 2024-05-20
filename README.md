Sommaire

    1. Introduction
    2. Objectifs du projet
    3. Description fonctionnelle
    4. Architecture du système
    5. Technologies utilisées
    6. Plan de développement
    7. Plan de test
    8. Maintenance et évolutivité

Document Technique pour le Projet de Gestion de Formation
1. Introduction<br>
Ce document technique décrit les spécifications et les détails de la mise en œuvre d'un système de gestion de formation. Ce projet a pour but de faciliter l'administration des formations, la gestion des participants, et le suivi des progrès.<br>
2. Objectifs du projet<br>
    • Automatiser la gestion des inscriptions aux formations.<br>
    • Suivre les progrès des participants.<br>
    • Générer des rapports sur l’efficacité des formations.<br>
    • Fournir une plateforme de gestion centralisée pour les formateurs et les participants.<br>
3. Description fonctionnelle<br>
3.1 Utilisateurs du système
    • Administrateurs : Gèrent l'ensemble du système, y compris les utilisateurs, les formations, et la comptabilité.
    • Formateurs : Créent et gèrent leurs formations, évaluent les étudiants, et enregistrent les présences.
    • Étudiants : S'inscrivent aux formations, suivent les cours, et consultent leurs notes et présences.
    • Comptables : Gèrent les aspects financiers, y compris les paiements des étudiants et des formateurs.
3.2 Fonctionnalités principales
    • Gestion des Utilisateurs : Création, mise à jour, et suppression des utilisateurs (administrateurs, formateurs, étudiants, comptables).
    • Gestion des Formations : Création, mise à jour, et suppression des formations.
    • Inscription aux Formations : Les étudiants peuvent s’inscrire aux formations disponibles.
    • Gestion des Notes : Les formateurs peuvent entrer et mettre à jour les notes des étudiants.
    • Gestion des Présences : Les formateurs peuvent enregistrer les présences des étudiants.
    • Gestion Comptable : Suivi des paiements des étudiants, des salaires des formateurs, et des autres dépenses et revenus.
Rapports et Statistiques : Génération de rapports sur les performances académiques et financières.
4. Architecture du système
4.1 Schéma général de l’architecture
L'architecture du système est basée sur un modèle client-serveur. Le système se compose des composants suivants :
    • Frontend : Interface utilisateur web développée en Html/Css/Bootstrap et JavaScript.
    • Backend : Serveur d’application gérant la logique métier et les opérations de base de données (Framework : Laravel).
    • Base de données : Système de gestion de base de données pour stocker les informations des utilisateurs et des formations (SGBD : MySQL).
4.2 Diagramme de l’architecture
(Fournir un diagramme visuel de l’architecture du système)
5. Technologies utilisées
    • Frontend : HTML5, CSS3,Bootstrap, JavaScript
    • Backend : Laravel
    • Base de données : MySQL
    • Serveur : Hébergement sur un serveur cloud 
    • Outils de développement : Git
6. Plan de développement
6.1 Méthodologie
Adoption de la méthodologie Agile avec des sprints de deux semaines.
6.2 Phases du projet
    • Phase 1 : Analyse des besoins et conception
    • Phase 2 : Développement de l’interface utilisateur
    • Phase 3 : Développement du backend
    • Phase 4 : Intégration de la base de données
    • Phase 5 : Tests et débogage
    • Phase 6 : Déploiement et formation des utilisateurs
    • Phase 7 : Maintenance et améliorations
7. Plan de test
7.1 Types de tests
    • Tests unitaires : Vérifier chaque composant individuellement.
    • Tests d'intégration : Vérifier l’interaction entre différents composants.
    • Tests fonctionnels : Vérifier que chaque fonctionnalité répond aux spécifications.
    • Tests de performance : Assurer que le système supporte la charge d’utilisateurs attendue.
7.2 Scénarios de test
    • Inscription d’un utilisateur
    • Création d’une formation par un formateur
    • Inscription à une formation par un participant
    • Suivi des progrès des participants
    • Opération de compatibilité
8. Maintenance 
    • Corrective : Correction des bugs détectés après la mise en production.
    • Préventive : Mise à jour des composants pour éviter des problèmes futurs.
    • Évolutive : Ajout de nouvelles fonctionnalités en fonction des besoins des utilisateurs.
 

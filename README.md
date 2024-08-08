Sommaire

    1. Introduction
    2. Objectifs du projet
    3. Description fonctionnelle
    4. Architecture du système
    5. Technologies utilisées
    6. Plan de développement
    7. Plan de test
    8. Maintenance et évolutivité

<b style= "text-align: center;">Document Technique pour le Projet de Gestion de Formation</b>
1. Introduction<br><br>
Ce document technique décrit les spécifications et les détails de la mise en œuvre d'un système de gestion de formation. Ce projet a pour but de faciliter l'administration des formations, la gestion des participants, et le suivi des progrès.<br><br>
2. Objectifs du projet<br><br>
    • Automatiser la gestion des inscriptions aux formations.<br>
    • Suivre les progrès des participants.<br>
    • Générer des rapports sur l’efficacité des formations.<br>
    • Fournir une plateforme de gestion centralisée pour les formateurs et les participants.<br><br>
3. Description fonctionnelle<br><br>
3.1 Utilisateurs du système<br>
    • Administrateurs : Gèrent l'ensemble du système, y compris les utilisateurs, les formations, et la comptabilité.<br>
    • Formateurs : Créent et gèrent leurs formations, évaluent les étudiants, et enregistrent les présences.<br>
    • Étudiants : S'inscrivent aux formations, suivent les cours, et consultent leurs notes et présences.<br>
    • Comptables : Gèrent les aspects financiers, y compris les paiements des étudiants et des formateurs.<br><br>
3.2 Fonctionnalités principales<br><br>
    • Gestion des Utilisateurs : Création, mise à jour, et suppression des utilisateurs (administrateurs, formateurs, étudiants, comptables).<br>
    • Gestion des Formations : Création, mise à jour, et suppression des formations.<br>
    • Inscription aux Formations : Les étudiants peuvent s’inscrire aux formations disponibles.<br>
    • Gestion des Notes : Les formateurs peuvent entrer et mettre à jour les notes des étudiants.<br>
    • Gestion des Présences : Les formateurs peuvent enregistrer les présences des étudiants.<br>
    • Gestion Comptable : Suivi des paiements des étudiants, des salaires des formateurs, et des autres dépenses et revenus.<br>
Rapports et Statistiques : Génération de rapports sur les performances académiques et financières.<br><br>
4. Architecture du système<br><br>
4.1 Schéma général de l’architecture<br>
L'architecture du système est basée sur un modèle client-serveur. Le système se compose des composants suivants :<br>
    • Frontend : Interface utilisateur web développée en Html/Css/Bootstrap et JavaScript.<br>
    • Backend : Serveur d’application gérant la logique métier et les opérations de base de données (Framework : Laravel).<br>
    • Base de données : Système de gestion de base de données pour stocker les informations des utilisateurs et des formations (SGBD : MySQL).<br>
4.2 Diagramme de l’architecture<br>
(Fournir un diagramme visuel de l’architecture du système)<br><br>
5. Technologies utilisées<br><br>
    • Frontend : HTML5, CSS3,Bootstrap, JavaScript<br>
    • Backend : Laravel<br>
    • Base de données : MySQL<br>
    • Serveur : Hébergement sur un serveur cloud<br> 
    • Outils de développement : Git<br><br>
6. Plan de développement<br><br>
6.1 Méthodologie<br>
Adoption de la méthodologie Agile avec des sprints de deux semaines.<br>
6.2 Phases du projet<br>
    • Phase 1 : Analyse des besoins et conception<br>
    • Phase 2 : Développement de l’interface utilisateur<br>
    • Phase 3 : Développement du backend<br>
    • Phase 4 : Intégration de la base de données<br>
    • Phase 5 : Tests et débogage<br>
    • Phase 6 : Déploiement et formation des utilisateurs<br>
    • Phase 7 : Maintenance et améliorations<br><br>
7. Plan de test<br><br>
7.1 Types de tests<br>
    • Tests unitaires : Vérifier chaque composant individuellement.<br>
    • Tests d'intégration : Vérifier l’interaction entre différents composants.<br>
    • Tests fonctionnels : Vérifier que chaque fonctionnalité répond aux spécifications.<br>
    • Tests de performance : Assurer que le système supporte la charge d’utilisateurs attendue.<br>
7.2 Scénarios de test<br>
    • Inscription d’un utilisateur<br>
    • Création d’une formation par un formateur<br>
    • Inscription à une formation par un participant<br>
    • Suivi des progrès des participants<br>
    • Opération de compatibilité<br><br>
8. Maintenance <br><br>
    • Corrective : Correction des bugs détectés après la mise en production.<br>
    • Préventive : Mise à jour des composants pour éviter des problèmes futurs.<br>
    • Évolutive : Ajout de nouvelles fonctionnalités en fonction des besoins des utilisateurs.<br>

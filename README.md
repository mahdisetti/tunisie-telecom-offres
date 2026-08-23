# Tunisie Telecom — offres partenaires et avantages employés

Application PHP 8.1+, MySQL/MariaDB et Apache organisée en MVC pour gérer les offres partenaires, les demandes signées des employés, les validations administratives et les tickets support.

## Installation avec XAMPP et phpMyAdmin

1. Copier le dossier `tunisie-telecom-offres` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL dans XAMPP.
3. Ouvrir phpMyAdmin, puis importer `database/schema.sql`.
4. Importer ensuite `database/seed.sql`.
5. Copier `.env.example` vers `.env` et vérifier les paramètres MySQL.
6. Activer `mod_rewrite` dans Apache si nécessaire.
7. Ouvrir `http://localhost/tunisie-telecom-offres/public/`.

## Comptes de démonstration

Tous les comptes de démonstration utilisent le mot de passe `password`. Modifiez-les avant toute mise en production.

- Administrateur : `admin@tunisietelecom.tn`
- Employée : `amira.bensalem@tunisietelecom.tn`
- Partenaire : `contact@labadira.tn`

## Fonctionnalités

- Authentification par rôle, sessions sécurisées et mots de passe hachés.
- Inscription des employés avec adresse professionnelle Tunisie Telecom.
- Inscription des partenaires et validation administrateur.
- Offres partenaires soumises avec signature électronique et validation administrateur.
- Consultation, filtrage et demandes employé avec signature électronique.
- Suivi des demandes, tickets, catégories et tableaux de bord.
- Protection CSRF, requêtes préparées PDO, échappement HTML et contrôle des rôles.
- API Python Flask optionnelle pour chatbot et recommandations.

## Service Python optionnel

Dans `python-ai`, installer Flask avec `pip install -r requirements.txt`, puis lancer `python app.py`. Le service écoute par défaut sur `http://127.0.0.1:5000`.

## Important

Le site hébergé fournit une démonstration interactive. Cette application PHP/MySQL doit être exécutée sur XAMPP, Apache ou un hébergement compatible PHP/MySQL. La validation juridique d’une signature électronique nécessite une intégration certifiée distincte.

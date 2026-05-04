# Documentation du Projet CashCash (Version PHP Native)

Ce document explique le rôle de chaque fichier créé pour la version PHP native de l'application CashCash.

## 1. `db.php` (Connexion à la base de données)
**Rôle :** Ce fichier est le pont entre l'application web et la base de données MySQL `db_cashcash`.
**Comment ça marche :** 
- Il utilise **PDO** (PHP Data Objects), qui est la méthode standard et sécurisée en PHP pour interagir avec une base de données.
- Il contient les identifiants de connexion (`$host`, `$db`, `$user`, `$pass`).
- En cas d'erreur de connexion, PDO lève une exception (`PDOException`), ce qui permet de repérer facilement si la base de données n'est pas allumée ou si le mot de passe est incorrect.

## 2. `index.php` (La page d'accueil / Vue Principale)
**Rôle :** C'est la page d'entrée de l'application (la vitrine). Elle affiche l'interface utilisateur.
**Comment ça marche :**
- La première ligne de code `require_once 'db.php';` inclut la connexion à la base de données (même si elle n'est pas encore utilisée pour afficher des données dynamiques sur cette page, elle prépare le terrain).
- Le reste du fichier est structuré en **HTML5** sémantique (`<header>`, `<section>`, `<footer>`), ce qui est excellent pour l'accessibilité et le SEO (référencement).
- L'architecture correspond **exactement** aux captures d'écran fournies :
  - **Hero** : L'accroche principale.
  - **Features** : Les cartes de fonctionnalités.
  - **Stats** : Les statistiques clés de l'entreprise.
  - **CTA (Call to Action)** : La zone invitant l'utilisateur à créer un compte.

## 3. `style.css` (La feuille de style)
**Rôle :** Ce fichier gère tout l'aspect visuel (le design) de `index.php`.
**Comment ça marche :**
- Il utilise la police de caractères **Inter** importée depuis Google Fonts pour un look moderne et épuré.
- Il définit des **variables CSS** (ex: `--primary-color: #046c4e;`) en haut du fichier. Cela permet de changer facilement la couleur principale partout d'un seul coup.
- Il utilise **Flexbox** et **CSS Grid** pour positionner les éléments (comme les cartes de fonctionnalités ou le menu de navigation).
- Il intègre des règles **Responsive** (Media Queries) à la fin pour que le site s'affiche correctement sur les téléphones et les tablettes.

## 4. `db_cashcash.sql` (La Base de Données)
**Rôle :** C'est le fichier que vous avez fourni. Il contient la structure (les tables) et les données de test de votre application de gestion des interventions.
**Points clés :**
- Il respecte les contraintes du BTS SIO (architecture relationnelle propre, clés étrangères).
- Il contient les mots de passe hachés (bcrypt) pour une sécurité optimale.
- Il gère les `familles`, `modeles`, `employes`, `techniciens`, `clients`, `interventions`, et `materiels`.

---
**Pour tester le projet :**
1. Assurez-vous que votre serveur (XAMPP, WAMP, ou Laragon) est lancé.
2. Importez `db_cashcash.sql` dans phpMyAdmin si ce n'est pas déjà fait.
3. Placez ce dossier `cashcash_php` dans `htdocs` ou `www`.
4. Accédez à `http://localhost/cashcash_php/` dans votre navigateur.

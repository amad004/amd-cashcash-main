<?php
// Inclusion de la connexion à la base de données
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CashCash - Gestion des interventions</title>
    <!-- Utilisation de la police Inter pour correspondre au design -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="container header-container">
            <div class="logo">
                <span class="logo-text">CashCash</span>
            </div>
            <a href="login.php" class="btn btn-outline">Sign in</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-container">
            <h1>Gestion des<br>interventions simplifiée</h1>
            <p>CashCash centralise la gestion de vos interventions, clients et équipements. Optimisez votre flux de
                travail et gagnez en efficacité.</p>
            <div class="hero-buttons">
                <a href="login.php" class="btn btn-primary">Espace Technicien</a>
                <a href="login.php" class="btn btn-secondary">Espace Gestionnaire</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Fonctionnalités principales</h2>
            <div class="features-grid">
                <!-- Carte 1 -->
                <div class="feature-card">
                    <h3>Gestion des interventions</h3>
                    <p>Créez, planifiez et suivez toutes vos interventions en temps réel.</p>
                </div>
                <!-- Carte 2 -->
                <div class="feature-card">
                    <h3>Suivi des clients</h3>
                    <p>Accédez à l'historique des interventions et aux informations clients.</p>
                </div>
                <!-- Carte 3 -->
                <div class="feature-card">
                    <h3>Gestion des équipements</h3>
                    <p>Répertoriez et gérez les équipements associés à chaque intervention.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats">
        <div class="container stats-container">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Interventions gérées</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">120+</span>
                <span class="stat-label">Clients satisfaits</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">98%</span>
                <span class="stat-label">Taux de réussite</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Support disponible</span>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container cta-container">
            <h2>Prêt à optimiser votre gestion ?</h2>
            <p>Rejoignez des dizaines d'entreprises qui utilisent déjà CashCash pour simplifier leur gestion
                d'interventions.</p>
            <div class="cta-buttons">
                <a href="#" class="btn btn-white">Créer un compte</a>
                <a href="#" class="btn btn-primary">Nous contacter</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-container">
            <div class="footer-logo">
                <span class="logo-text">CashCash</span>
            </div>
            <div class="footer-links">
                <a href="#">À propos</a>
                <a href="#">Contact</a>
                <a href="#">Mentions légales</a>
            </div>
        </div>
    </footer>

</body>

</html>
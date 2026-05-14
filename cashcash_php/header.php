<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CashCash - Espace <?php echo isset($_SESSION['employe_role']) ? ucfirst(htmlspecialchars($_SESSION['employe_role'])) : 'Privé'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-layout {
            display: flex;
            min-height: 100vh;
            background-color: var(--bg-light);
        }
        .sidebar {
            width: 250px;
            background-color: var(--white);
            border-right: 1px solid var(--border-color);
            padding: 20px 0;
            display: flex;
            flex-direction: column;
        }
        .sidebar-logo {
            padding: 0 20px 20px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
        }
        .nav-link {
            padding: 12px 20px;
            color: var(--text-light);
            display: block;
            transition: all 0.2s;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            background-color: var(--bg-light);
            color: var(--primary-color);
            border-left: 4px solid var(--primary-color);
        }
        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        .top-bar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 30px;
            background-color: var(--white);
            padding: 15px 30px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .card {
            background-color: var(--white);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            margin-bottom: 20px;
        }
        /* Tables styling */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .table th {
            font-weight: 600;
            color: var(--text-color);
            background-color: #f8fafc;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-info { background-color: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <!-- Sidebar / Menu -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <a href="dashboard.php" class="logo"><span class="logo-text">CashCash</span></a>
        </div>
        
        <a href="dashboard.php" class="nav-link">Tableau de bord</a>
        
        <?php if (isset($_SESSION['employe_role']) && strtolower($_SESSION['employe_role']) === 'technicien'): ?>
            <div style="padding: 15px 20px 5px; font-size: 12px; text-transform: uppercase; color: #9ca3af; font-weight: 700;">Menu Technicien</div>
            <a href="rechercher_client.php" class="nav-link">Rechercher un client</a>
            <a href="liste_interventions.php" class="nav-link">Mes interventions</a>
        <?php endif; ?>

        <?php if (isset($_SESSION['employe_role']) && strtolower($_SESSION['employe_role']) === 'gestionnaire'): ?>
            <div style="padding: 15px 20px 5px; font-size: 12px; text-transform: uppercase; color: #9ca3af; font-weight: 700;">Menu Gestionnaire</div>
            <a href="gestion_techniciens.php" class="nav-link">Gestion des techniciens</a>
            <a href="assigner_intervention.php" class="nav-link">Assigner une intervention</a>
        <?php endif; ?>
    </div>

    <!-- Contenu Principal -->
    <div class="main-content">
        <!-- Barre du haut -->
        <div class="top-bar">
            <div class="user-info">
                <span><?php echo isset($_SESSION['employe_prenom']) ? htmlspecialchars($_SESSION['employe_prenom'] . ' ' . $_SESSION['employe_nom']) : 'Utilisateur'; ?> (<?php echo isset($_SESSION['employe_role']) ? ucfirst($_SESSION['employe_role']) : ''; ?>)</span>
                <a href="logout.php" class="btn btn-outline" style="padding: 6px 12px; font-size: 13px; border-color: #ef4444; color: #ef4444;">Déconnexion</a>
            </div>
        </div>

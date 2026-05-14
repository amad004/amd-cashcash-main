<?php
session_start();
require_once 'db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['employe_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';
?>

<div class="card">
    <h2>Bienvenue dans votre espace !</h2>
    <p style="color: var(--text-light); margin-top: 10px;">Vous êtes connecté(e) avec succès au système de gestion CashCash.</p>
    <span class="badge badge-success" style="margin-top: 15px; display: inline-block;">Rôle : <?php echo htmlspecialchars($_SESSION['employe_role']); ?></span>
</div>

<?php if (strtolower($_SESSION['employe_role']) === 'technicien'): ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div class="card">
            <h3>Rechercher un client</h3>
            <p style="margin-bottom: 15px; color: var(--text-light);">Consultez les informations d'un client et ses matériels sous contrat.</p>
            <a href="rechercher_client.php" class="btn btn-primary" style="font-size: 14px;">Rechercher</a>
        </div>
        <div class="card">
            <h3>Mes interventions</h3>
            <p style="margin-bottom: 15px; color: var(--text-light);">Visualisez et validez les interventions qui vous sont assignées.</p>
            <a href="liste_interventions.php" class="btn btn-outline" style="font-size: 14px;">Voir la liste</a>
        </div>
    </div>
<?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div class="card">
            <h3>Gestion des techniciens</h3>
            <p style="margin-bottom: 15px; color: var(--text-light);">Consultez la liste des techniciens et leurs statistiques.</p>
            <a href="gestion_techniciens.php" class="btn btn-primary" style="font-size: 14px;">Gérer</a>
        </div>
        <div class="card">
            <h3>Assigner une intervention</h3>
            <p style="margin-bottom: 15px; color: var(--text-light);">Créez une nouvelle intervention pour un client et affectez-la.</p>
            <a href="assigner_intervention.php" class="btn btn-outline" style="font-size: 14px;">Nouvelle assignation</a>
        </div>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

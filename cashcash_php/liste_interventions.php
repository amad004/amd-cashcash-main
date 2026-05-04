<?php
session_start();
require_once 'db.php';

// Vérification de sécurité : Seul un technicien peut accéder
if (!isset($_SESSION['employe_role']) || $_SESSION['employe_role'] !== 'technicien') {
    header("Location: dashboard.php");
    exit();
}

$matricule_technicien = $_SESSION['employe_id'];
$interventions = [];
$error = null;

try {
    // Récupération des interventions du technicien connecté
    $stmt = $pdo->prepare("
        SELECT i.numero_intervent, i.date_visite, i.heure_visite, i.etat, c.raison_sociale, c.numero_client, c.adresse, c.telephone_client
        FROM intervention i
        JOIN client c ON i.numero_client = c.numero_client
        WHERE i.matricule_technicien = :matricule
        ORDER BY i.date_visite ASC, i.heure_visite ASC
    ");
    $stmt->execute(['matricule' => $matricule_technicien]);
    $interventions = $stmt->fetchAll();
} catch (\PDOException $e) {
    $error = "Erreur de base de données : " . $e->getMessage();
}

include 'header.php';
?>

<div class="card">
    <h2>Mes interventions</h2>
    <p style="color: var(--text-light); margin-top: 5px;">Voici la liste des visites planifiées pour vous.</p>
</div>

<?php if (isset($_SESSION['success_msg'])): ?>
    <div class="card" style="background-color: #d1fae5; color: #065f46; border-color: #34d399;">
        <?php echo htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="card" style="background-color: #fee2e2; color: #dc2626; border-color: #f87171;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="card">
    <?php if (count($interventions) > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Date & Heure</th>
                    <th>Client</th>
                    <th>Adresse</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($interventions as $inv): ?>
                    <tr>
                        <td>
                            <strong><?php echo date('d/m/Y', strtotime($inv['date_visite'])); ?></strong><br>
                            <span style="color: var(--text-light); font-size: 13px;"><?php echo date('H:i', strtotime($inv['heure_visite'])); ?></span>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($inv['raison_sociale']); ?></strong><br>
                            <span style="color: var(--text-light); font-size: 13px;">Tél: <?php echo htmlspecialchars($inv['telephone_client']); ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($inv['adresse']); ?></td>
                        <td>
                            <?php 
                                if ($inv['etat'] === 'terminee') {
                                    echo '<span class="badge badge-success">Terminée</span>';
                                } elseif ($inv['etat'] === 'en_cours') {
                                    echo '<span class="badge badge-warning">En cours</span>';
                                } else {
                                    echo '<span class="badge badge-info">Planifiée</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <?php if ($inv['etat'] !== 'terminee'): ?>
                                <a href="valider_intervention.php?id=<?php echo $inv['numero_intervent']; ?>" class="btn btn-primary" style="font-size: 12px; padding: 6px 12px;" onclick="return confirm('Êtes-vous sûr de vouloir marquer cette intervention comme terminée ?');">Valider</a>
                            <?php endif; ?>
                            <a href="generer_pdf.php?id=<?php echo $inv['numero_intervent']; ?>" class="btn btn-outline" style="font-size: 12px; padding: 6px 12px;" target="_blank">Fiche PDF</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: var(--text-light); text-align: center; padding: 20px;">Vous n'avez aucune intervention d'assignée pour le moment.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

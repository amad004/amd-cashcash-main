<?php
session_start();
require_once 'db.php';

// Vérification de sécurité : Assistant ou Responsable uniquement
if (!isset($_SESSION['employe_role']) || !in_array($_SESSION['employe_role'], ['assistant', 'responsable'])) {
    header("Location: dashboard.php");
    exit();
}

$techniciens = [];
$error = null;

try {
    // Requête pour lister les techniciens avec leurs infos et le nombre d'interventions en cours
    $stmt = $pdo->query("
        SELECT e.matricule, e.nom_employe, e.prenom_employe, t.telephone_mobile, t.qualification, a.nom_agence,
               (SELECT COUNT(*) FROM intervention i WHERE i.matricule_technicien = e.matricule AND i.etat != 'terminee') as interventions_en_cours
        FROM employe e
        JOIN technicien t ON e.matricule = t.matricule
        JOIN agence a ON t.numero_agence = a.numero_agence
        WHERE e.role = 'technicien'
        ORDER BY e.nom_employe ASC
    ");
    $techniciens = $stmt->fetchAll();
} catch (\PDOException $e) {
    $error = "Erreur de base de données : " . $e->getMessage();
}

include 'header.php';
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2>Gestion des Techniciens</h2>
            <p style="color: var(--text-light); margin-top: 5px;">Supervisez l'équipe technique de votre agence.</p>
        </div>
        <a href="assigner_intervention.php" class="btn btn-primary">Nouvelle intervention</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="card" style="background-color: #fee2e2; color: #dc2626; border-color: #f87171;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="card">
    <?php if (count($techniciens) > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom & Prénom</th>
                    <th>Téléphone</th>
                    <th>Qualification</th>
                    <th>Agence</th>
                    <th>Charge de travail</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($techniciens as $tech): ?>
                    <tr>
                        <td><strong>#<?php echo htmlspecialchars($tech['matricule']); ?></strong></td>
                        <td><?php echo htmlspecialchars($tech['nom_employe'] . ' ' . $tech['prenom_employe']); ?></td>
                        <td><?php echo htmlspecialchars($tech['telephone_mobile']); ?></td>
                        <td><?php echo htmlspecialchars($tech['qualification']); ?></td>
                        <td><?php echo htmlspecialchars($tech['nom_agence']); ?></td>
                        <td>
                            <?php 
                                $nb = $tech['interventions_en_cours'];
                                if ($nb > 5) {
                                    echo '<span class="badge badge-warning">'.$nb.' intervention(s)</span>';
                                } elseif ($nb > 0) {
                                    echo '<span class="badge badge-info">'.$nb.' intervention(s)</span>';
                                } else {
                                    echo '<span class="badge badge-success">Disponible</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <a href="assigner_intervention.php?technicien=<?php echo $tech['matricule']; ?>" class="btn btn-outline" style="font-size: 12px; padding: 6px 12px;">Assigner</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: var(--text-light); text-align: center; padding: 20px;">Aucun technicien trouvé dans la base de données.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

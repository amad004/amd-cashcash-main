<?php
session_start();
require_once 'db.php';

// Vérification de sécurité : Seul un technicien peut accéder
if (!isset($_SESSION['employe_role']) || $_SESSION['employe_role'] !== 'technicien') {
    header("Location: dashboard.php");
    exit();
}

$search = $_GET['search'] ?? '';
$client = null;
$materiels = [];
$error = null;

if (!empty($search)) {
    try {
        // Recherche du client par numéro ou nom (raison sociale)
        $stmt = $pdo->prepare("SELECT * FROM client WHERE numero_client = :search OR raison_sociale LIKE :search_like");
        $stmt->execute([
            'search' => $search,
            'search_like' => "%$search%"
        ]);
        $client = $stmt->fetch();

        if ($client) {
            // Récupérer les matériels sous contrat de ce client
            $stmtMat = $pdo->prepare("
                SELECT m.numero_serie, m.date_installation, mo.libelle_modele, f.libelle_famille, c.numero_contrat, c.date_echeance 
                FROM materiel m
                JOIN modele mo ON m.ref_modele = mo.ref_modele
                JOIN famille f ON mo.code_famille = f.code_famille
                LEFT JOIN contrat_maintenance c ON m.numero_contrat = c.numero_contrat
                WHERE m.numero_client = :id_client
            ");
            $stmtMat->execute(['id_client' => $client['numero_client']]);
            $materiels = $stmtMat->fetchAll();
        } else {
            $error = "Aucun client trouvé avec ces critères.";
        }
    } catch (\PDOException $e) {
        $error = "Erreur de base de données : " . $e->getMessage();
    }
}

include 'header.php';
?>

<div class="card">
    <h2>Rechercher un client</h2>
    <form action="" method="GET" style="display: flex; gap: 15px; margin-top: 20px;">
        <input type="text" name="search" class="form-control" placeholder="Numéro client ou Raison sociale" value="<?php echo htmlspecialchars($search); ?>" style="max-width: 400px; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px;">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
</div>

<?php if ($error): ?>
    <div class="card" style="background-color: #fee2e2; color: #dc2626; border-color: #f87171;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if ($client): ?>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h3 style="color: var(--primary-color); margin-bottom: 10px;"><?php echo htmlspecialchars($client['raison_sociale']); ?></h3>
                <p><strong>N° Client :</strong> <?php echo htmlspecialchars($client['numero_client']); ?></p>
                <p><strong>Adresse :</strong> <?php echo htmlspecialchars($client['adresse']); ?></p>
                <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($client['telephone_client']); ?></p>
                <p><strong>Distance :</strong> <?php echo htmlspecialchars($client['distance_km']); ?> km</p>
                <p><strong>Durée déplacement :</strong> <?php echo htmlspecialchars($client['duree_deplacement']); ?> min</p>
            </div>
            <!-- Lien vers la modification si besoin -->
            <a href="modifier_client.php?id=<?php echo $client['numero_client']; ?>" class="btn btn-secondary" style="font-size: 13px;">Modifier temps/distance</a>
        </div>
    </div>

    <div class="card">
        <h3>Matériels sous contrat</h3>
        <?php if (count($materiels) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>N° Série</th>
                        <th>Type / Modèle</th>
                        <th>Date d'installation</th>
                        <th>N° Contrat</th>
                        <th>Échéance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materiels as $mat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($mat['numero_serie']); ?></td>
                            <td><?php echo htmlspecialchars($mat['libelle_famille'] . ' - ' . $mat['libelle_modele']); ?></td>
                            <td><?php echo $mat['date_installation'] ? date('d/m/Y', strtotime($mat['date_installation'])) : 'N/A'; ?></td>
                            <td><?php echo htmlspecialchars($mat['numero_contrat'] ?? 'Aucun'); ?></td>
                            <td>
                                <?php 
                                    if ($mat['date_echeance']) {
                                        $isExpired = strtotime($mat['date_echeance']) < time();
                                        echo '<span class="badge ' . ($isExpired ? 'badge-warning' : 'badge-success') . '">' . date('d/m/Y', strtotime($mat['date_echeance'])) . '</span>';
                                    } else {
                                        echo 'N/A';
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="margin-top: 15px; color: var(--text-light);">Aucun matériel trouvé pour ce client.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>

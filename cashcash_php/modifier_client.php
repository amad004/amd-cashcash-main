<?php
session_start();
require_once 'db.php';

// Vérification de sécurité : Seul un technicien peut accéder
if (!isset($_SESSION['employe_role']) || $_SESSION['employe_role'] !== 'technicien') {
    header("Location: dashboard.php");
    exit();
}

$id_client = $_GET['id'] ?? null;
$client = null;
$success = null;
$error = null;

if (!$id_client) {
    header("Location: rechercher_client.php");
    exit();
}

// Traitement du formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $distance = $_POST['distance'] ?? 0;
    $temps = $_POST['temps'] ?? 0;

    try {
        $stmt = $pdo->prepare("UPDATE client SET distance_km = :distance, duree_deplacement = :temps WHERE numero_client = :id");
        $stmt->execute([
            'distance' => $distance,
            'temps' => $temps,
            'id' => $id_client
        ]);
        $success = "Les informations de déplacement ont été mises à jour avec succès.";
    } catch (\PDOException $e) {
        $error = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}

// Récupération des données du client
try {
    $stmt = $pdo->prepare("SELECT * FROM client WHERE numero_client = :id");
    $stmt->execute(['id' => $id_client]);
    $client = $stmt->fetch();

    if (!$client) {
        header("Location: rechercher_client.php");
        exit();
    }
} catch (\PDOException $e) {
    $error = "Erreur de base de données : " . $e->getMessage();
}

include 'header.php';
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Modifier le temps d'intervention</h2>
        <a href="rechercher_client.php?search=<?php echo urlencode($client['numero_client']); ?>" class="btn btn-outline" style="font-size: 13px;">Retour au client</a>
    </div>
</div>

<?php if ($success): ?>
    <div class="card" style="background-color: #d1fae5; color: #065f46; border-color: #34d399;">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="card" style="background-color: #fee2e2; color: #dc2626; border-color: #f87171;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if ($client): ?>
<div class="card" style="max-width: 600px;">
    <h3 style="margin-bottom: 20px; color: var(--primary-color);"><?php echo htmlspecialchars($client['raison_sociale']); ?></h3>
    
    <form action="" method="POST">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 500; margin-bottom: 8px;">Distance en km</label>
            <input type="number" name="distance" value="<?php echo htmlspecialchars($client['distance_km']); ?>" class="form-control" style="padding: 10px; width: 100%; border: 1px solid var(--border-color); border-radius: 6px;" required min="0">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 500; margin-bottom: 8px;">Temps de déplacement (en minutes)</label>
            <input type="number" name="temps" value="<?php echo htmlspecialchars($client['duree_deplacement']); ?>" class="form-control" style="padding: 10px; width: 100%; border: 1px solid var(--border-color); border-radius: 6px;" required min="0">
        </div>
        
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>

<?php
session_start();
require_once 'db.php';

// Vérification de sécurité
if (!isset($_SESSION['employe_role']) || !in_array($_SESSION['employe_role'], ['assistant', 'responsable'])) {
    header("Location: dashboard.php");
    exit();
}

$success = null;
$error = null;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client = $_POST['client'] ?? '';
    $technicien = $_POST['technicien'] ?? '';
    $date = $_POST['date'] ?? '';
    $heure = $_POST['heure'] ?? '';

    if (empty($client) || empty($technicien) || empty($date) || empty($heure)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO intervention (date_visite, heure_visite, etat, matricule_technicien, numero_client) VALUES (:date, :heure, 'planifiee', :tech, :client)");
            $stmt->execute([
                'date' => $date,
                'heure' => $heure,
                'tech' => $technicien,
                'client' => $client
            ]);
            $success = "L'intervention a été assignée avec succès !";
        } catch (\PDOException $e) {
            $error = "Erreur lors de l'assignation : " . $e->getMessage();
        }
    }
}

// Récupération des listes pour le formulaire
try {
    $clients = $pdo->query("SELECT numero_client, raison_sociale FROM client ORDER BY raison_sociale ASC")->fetchAll();
    $techniciens = $pdo->query("SELECT e.matricule, e.nom_employe, e.prenom_employe, t.qualification FROM employe e JOIN technicien t ON e.matricule = t.matricule WHERE e.role = 'technicien' ORDER BY e.nom_employe ASC")->fetchAll();
} catch (\PDOException $e) {
    $error = "Erreur lors du chargement des listes : " . $e->getMessage();
}

$tech_preselectionne = $_GET['technicien'] ?? '';

include 'header.php';
?>

<div class="card">
    <h2>Assigner une intervention</h2>
    <p style="color: var(--text-light); margin-top: 5px;">Planifiez une visite d'intervention chez un client.</p>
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

<div class="card" style="max-width: 600px;">
    <form action="" method="POST">
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 500; margin-bottom: 8px;">Client à visiter</label>
            <select name="client" class="form-control" style="padding: 10px; width: 100%; border: 1px solid var(--border-color); border-radius: 6px; background-color: var(--white);" required>
                <option value="">Sélectionnez un client...</option>
                <?php foreach ($clients as $c): ?>
                    <option value="<?php echo $c['numero_client']; ?>"><?php echo htmlspecialchars($c['raison_sociale'] . ' (#' . $c['numero_client'] . ')'); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 500; margin-bottom: 8px;">Technicien assigné</label>
            <select name="technicien" class="form-control" style="padding: 10px; width: 100%; border: 1px solid var(--border-color); border-radius: 6px; background-color: var(--white);" required>
                <option value="">Sélectionnez un technicien...</option>
                <?php foreach ($techniciens as $t): ?>
                    <option value="<?php echo $t['matricule']; ?>" <?php echo ($tech_preselectionne == $t['matricule']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($t['nom_employe'] . ' ' . $t['prenom_employe'] . ' - ' . $t['qualification']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; gap: 15px; margin-bottom: 20px;">
            <div style="flex: 1;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px;">Date prévue</label>
                <input type="date" name="date" class="form-control" style="padding: 10px; width: 100%; border: 1px solid var(--border-color); border-radius: 6px;" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div style="flex: 1;">
                <label style="display: block; font-weight: 500; margin-bottom: 8px;">Heure prévue</label>
                <input type="time" name="heure" class="form-control" style="padding: 10px; width: 100%; border: 1px solid var(--border-color); border-radius: 6px;" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Valider l'assignation</button>
    </form>
</div>

<?php include 'footer.php'; ?>

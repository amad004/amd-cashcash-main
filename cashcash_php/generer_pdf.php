<?php
session_start();
require_once 'db.php';

// Vérification de sécurité
if (!isset($_SESSION['employe_role'])) {
    header("Location: login.php");
    exit();
}

$id_intervention = $_GET['id'] ?? null;
$intervention = null;
$materiels = [];

if (!$id_intervention) {
    die("ID d'intervention manquant.");
}

try {
    // Récupération des détails de l'intervention, du client et du technicien
    $stmt = $pdo->prepare("
        SELECT i.*, c.*, e.nom_employe, e.prenom_employe, t.telephone_mobile
        FROM intervention i
        JOIN client c ON i.numero_client = c.numero_client
        JOIN employe e ON i.matricule_technicien = e.matricule
        JOIN technicien t ON e.matricule = t.matricule
        WHERE i.numero_intervent = :id
    ");
    $stmt->execute(['id' => $id_intervention]);
    $intervention = $stmt->fetch();

    if (!$intervention) {
        die("Intervention introuvable.");
    }

    // Récupération des matériels associés à ce client (pour contrôle)
    $stmtMat = $pdo->prepare("
        SELECT m.numero_serie, mo.libelle_modele, f.libelle_famille 
        FROM materiel m
        JOIN modele mo ON m.ref_modele = mo.ref_modele
        JOIN famille f ON mo.code_famille = f.code_famille
        WHERE m.numero_client = :client
    ");
    $stmtMat->execute(['client' => $intervention['numero_client']]);
    $materiels = $stmtMat->fetchAll();

} catch (\PDOException $e) {
    die("Erreur BDD : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Intervention #<?php echo $id_intervention; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #111827;
            line-height: 1.5;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .page {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #046c4e;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #046c4e;
            letter-spacing: -0.5px;
        }
        .doc-title {
            text-align: right;
        }
        .doc-title h1 {
            margin: 0;
            font-size: 24px;
            color: #111827;
        }
        .doc-title p {
            margin: 5px 0 0;
            color: #4b5563;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .box {
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 8px;
        }
        .box h3 {
            margin-top: 0;
            font-size: 14px;
            text-transform: uppercase;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .box p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f9fafb;
            font-weight: 600;
        }
        .signature-box {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-area {
            border: 1px solid #e5e7eb;
            width: 300px;
            height: 150px;
            padding: 10px;
            border-radius: 8px;
        }
        .btn-print {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #046c4e;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }
        @media print {
            body { background: white; padding: 0; }
            .page { box-shadow: none; padding: 0; max-width: 100%; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print">Imprimer / Sauvegarder en PDF</button>

    <div class="page">
        <div class="header">
            <div class="logo">CashCash</div>
            <div class="doc-title">
                <h1>Fiche d'Intervention</h1>
                <p>Référence : #<?php echo str_pad($id_intervention, 5, '0', STR_PAD_LEFT); ?></p>
            </div>
        </div>

        <div class="grid-2">
            <div class="box">
                <h3>Informations Client</h3>
                <p><strong>Raison Sociale :</strong> <?php echo htmlspecialchars($intervention['raison_sociale']); ?></p>
                <p><strong>SIREN :</strong> <?php echo htmlspecialchars($intervention['siren']); ?></p>
                <p><strong>Adresse :</strong> <?php echo htmlspecialchars($intervention['adresse']); ?></p>
                <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($intervention['telephone_client']); ?></p>
            </div>
            
            <div class="box">
                <h3>Détails de la visite</h3>
                <p><strong>Date prévue :</strong> <?php echo date('d/m/Y', strtotime($intervention['date_visite'])); ?></p>
                <p><strong>Heure :</strong> <?php echo date('H:i', strtotime($intervention['heure_visite'])); ?></p>
                <p><strong>Statut :</strong> <?php echo ucfirst(htmlspecialchars(str_replace('_', ' ', $intervention['etat']))); ?></p>
                <p><strong>Technicien assigné :</strong> <?php echo htmlspecialchars($intervention['prenom_employe'] . ' ' . $intervention['nom_employe']); ?></p>
            </div>
        </div>

        <h3>Matériels sur site (à contrôler)</h3>
        <?php if (count($materiels) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Famille</th>
                        <th>Modèle</th>
                        <th>N° de Série</th>
                        <th>Temps passé (min)</th>
                        <th>Commentaire / État</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materiels as $mat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($mat['libelle_famille']); ?></td>
                            <td><?php echo htmlspecialchars($mat['libelle_modele']); ?></td>
                            <td><?php echo htmlspecialchars($mat['numero_serie']); ?></td>
                            <td></td> <!-- Espace vide pour que le technicien remplisse à la main sur papier -->
                            <td></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucun matériel enregistré pour ce client.</p>
        <?php endif; ?>

        <div class="signature-box">
            <div class="signature-area">
                <span style="color: #6b7280; font-size: 14px;">Signature du technicien :</span>
            </div>
            <div class="signature-area">
                <span style="color: #6b7280; font-size: 14px;">Signature du client (et cachet) :</span>
            </div>
        </div>
    </div>

</body>
</html>

<?php
include_once 'config/connexion.php';

// Récupérer l'ID du colis depuis l'URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Récupérer les infos du colis
$req = "SELECT * FROM colis WHERE id = ?";
$res = $pdo->prepare($req);
$res->execute([$id]);
$colis = $res->fetch();

// Vérifier si le colis existe
if (!$colis) {
    header("Location: colis.php");
    exit;
}

// Mise à jour de l'étape du colis
if (isset($_POST['mettre_a_jour'])) {
    $nouveau_statut = $_POST['statut'];

    // Vérifier si le colis n'est pas déjà livré
    if ($colis['statut'] != 'Livré') {
        // Insérer dans la table suivi_colis (historique)
        $req_suivi = "INSERT INTO suivi_colis(id_colis, ancien_statut, nouveau_statut, date_heure) VALUES (?,?,?,NOW())";
        $res_suivi = $pdo->prepare($req_suivi);
        $res_suivi->execute([$id, $colis['statut'], $nouveau_statut]);

        // Mettre à jour le statut dans la table colis
        $req_update = "UPDATE colis SET statut = ? WHERE id = ?";
        $res_update = $pdo->prepare($req_update);
        $res_update->execute([$nouveau_statut, $id]);

        // Rafraîchir les données du colis
        $res = $pdo->prepare("SELECT * FROM colis WHERE id = ?");
        $res->execute([$id]);
        $colis = $res->fetch();
    }
}

// Récupérer l'historique du colis
$historique = [];
try {
    $req_historique = "SELECT * FROM suivi_colis WHERE id_colis = ? ORDER BY date_heure DESC";
    $res_historique = $pdo->prepare($req_historique);
    $res_historique->execute([$id]);
    $historique = $res_historique->fetchAll();
} catch (PDOException $e) {
    // La table suivi_colis n'existe pas encore, continuer sans erreur
}

// Définir les étapes possibles dans l'ordre
$etapes = ['Enregistré', 'Pris en charge', 'En transit', 'Arrivé à destination', 'Livré'];

// Déterminer l'index de l'étape actuelle
$index_actuel = array_search($colis['statut'], $etapes);
// Les étapes disponibles sont la statut actuel et les suivantes
$etapes_disponibles = array_slice($etapes, $index_actuel);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUIVI-COLIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="index.php" class="navbar-brand">SUIVI COLIS</a>
            <a href="colis.php" class="btn btn-secondary">Gestion des Colis</a>
        </div>
    </nav>
    <div class="container mt-2">
        <!-- Affichage du numéro du colis -->
        <div class="card-header bg-primary text-white"><?= $colis['numero_suivi'] ?></div>

        <!-- Infos du colis -->
        <div class="card">
            <div class="card-body">
                <p><strong>Client :</strong> <?= $colis['client'] ?></p>
                <p><strong>Statut :</strong> <strong><?= $colis['statut'] ?></strong></p>

                <!-- Alerte si le colis est livré -->
                <?php if ($colis['statut'] == 'Livré') { ?>
                    <div class="alert alert-success">Colis livré. Modification interdite.</div>
                <?php } else { ?>
                    <!-- Formulaire de changement d'étape -->
                    <form method="post">
                        <div class="row">
                            <div class="col-6">
                                <label for="">Nouvelle étape</label>
                                <select class="form-control" name="statut">
                                    <?php foreach ($etapes_disponibles as $etape) { ?>
                                        <option value="<?= $etape ?>"><?= $etape ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button class="btn btn-success" name="mettre_a_jour">Mettre à jour</button>
                        </div>
                    </form>
                <?php } ?>
            </div>
        </div>

        <!-- Historique du colis -->
        <div class="card-header mt-3">SUIVI</div>
        <div class="card">
            <div class="card-body">
                <?php if (count($historique) > 0) { ?>
                    <?php foreach ($historique as $h) { ?>
                        <div class="mb-3">
                            <strong><?= $h['nouveau_statut'] ?></strong>
                            <br>
                            <small class="text-muted"><?= $h['date_heure'] ?></small>
                        </div>
                        <hr>
                    <?php } ?>
                <?php } else { ?>
                    <p class="text-muted">Aucun historique</p>
                <?php } ?>
            </div>
        </div>

        <!-- Bouton retour -->
        <div class="mt-2">
            <a href="colis.php" class="btn btn-secondary">Retour</a>
        </div>
    </div>

</body>

</html>

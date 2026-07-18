<?php
include_once 'config/connexion.php';

// Compter les colis livrés
$req_livres = "SELECT COUNT(*) as total FROM colis WHERE statut = 'Livré'";
$res_livres = $pdo->query($req_livres);
$colisLivres = $res_livres->fetch()['total'];

// Compter les colis en transit
$req_transit = "SELECT COUNT(*) as total FROM colis WHERE statut = 'En transit'";
$res_transit = $pdo->query($req_transit);
$colisTransit = $res_transit->fetch()['total'];

// Compter les colis arrivés à destination
$req_arrives = "SELECT COUNT(*) as total FROM colis WHERE statut = 'Arrivé à destination'";
$res_arrives = $pdo->query($req_arrives);
$colisArrives = $res_arrives->fetch()['total'];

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
    <div class="container">
        <div class="row mt-2">
            <div class="col">
                <div class="card">
                    <div class="card-header text-center h3 text-white bg-success">Total Colis Livrés</div>
                    <div class="card-body h3 text-center"><?= $colisLivres ?></div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-header text-center h3 text-white bg-warning">Total Colis En Transit</div>
                    <div class="card-body h3 text-center"><?= $colisTransit ?></div>
                </div>
            </div>
            <div class="col">
                <div class="card">
                    <div class="card-header text-center h3 text-white bg-info">Total Colis Arrivés</div>
                    <div class="card-body h3 text-center"><?= $colisArrives ?></div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
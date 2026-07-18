<?php
include_once 'config/connexion.php';
// Ajout d'un colis dans la BD
if (isset($_POST['ajouter'])) {
    // Définir la requete préparée
    $req = "INSERT INTO colis(numero_suivi,client,telephone,description,statut) VALUES (?,?,?,?,?)";
    // Préparer la req
    $res = $pdo->prepare($req);
    // Extraire les données de $_POST pour que les attributs name du formulaire soient des variables
    extract($_POST);
    // Exécution de la requete avec les valeurs
    $res->execute([$numero, $client, $telephone, $description, 'Enregistré']);
    // Redirection vers la page
    header("Location: colis.php");
    exit;
}

// Liste des colis
 $req = $pdo->query("SELECT * FROM colis ORDER BY id DESC");
 $listeColis = $req->fetchAll();
//  Générer numero colis SC-anneemoisjour-numero
$numeroColis = "SC-".date("Ymd")."-".count($listeColis) +1;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUIVI-COLIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a href="index.php" class="navbar-brand">SUIVI COLIS</a>
            <a href="colis.php" class="btn btn-secondary">Gestion des Colis</a>
        </div>
    </nav>
    <div class="container mt-2">
        <!-- Formulaire d'ajout d'un colis -->
        <div class="card">
            <div class="card-header bg-dark text-white h4">Ajouter un colis</div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-6">
                            <label for="">Numéro</label>
                            <input readonly type="text" value="<?= $numeroColis ?>" class="form-control" name="numero">
                        </div>
                        <div class="col-6">
                            <label for="">Nom Complet Client</label>
                            <input type="text" class="form-control" name="client">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label for="">Téléphone</label>
                            <input type="text" class="form-control" name="telephone">
                        </div>
                        <div class="col-6">
                            <label for="">Description</label>
                            <input type="text" class="form-control" name="description">
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <button class="btn btn-success" name="ajouter">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Tableau liste des colis de la BD -->
        <div class="card-header mt-2">LISTE DES COLIS</div>
        <div class="mb-2">
            <label>Rechercher :</label>
            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un colis...">
        </div>
        <table class="table table-hover" id="tableColis">
            <thead class="table-info">
                <tr>
                    <th>Numéro</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listeColis as $key => $c) { ?>
                   <tr>
                        <td><?= $c['numero_suivi'] ?></td>
                        <td><?= $c['client'] ?></td>
                        <td><?= $c['telephone'] ?></td>
                        <td><?= $c['description'] ?></td>
                        <td><span class="badge <?= $c['statut'] == "Livré" ? "bg-success" : "bg-warning" ?> "><?= $c['statut'] ?></span></td
>
                        <td>
                            <a class="btn btn-info btn-sm" href="suivi.php?id=<?= $c['id'] ?>">Détail</a>
                        </td>
                   </tr>
               <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#tableColis').DataTable({
                "language": {
                    "lengthMenu": "Afficher _MENU_ colis par page",
                    "zeroRecords": "Aucun colis trouvé",
                    "info": "Affichage _START_ à _END_ sur _TOTAL_ colis",
                    "infoEmpty": "Affichage 0 à 0 sur 0 colis",
                    "infoFiltered": "(filtré de _MAX_ colis au total)",
                    "search": "Rechercher :",
                    "paginate": {
                        "first": "Première",
                        "last": "Dernière",
                        "next": "Suivant",
                        "previous": "Précédent"
                    }
                },
                "pageLength": 5,
                "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                       "<'row'<'col-sm-12'tr>>" +
                       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
            });

            // Recherche personnalisée en temps réel
            $('#searchInput').on('keyup', function() {
                table.search(this.value).draw();
            });
        });
    </script>
</body>

</html>
<?php

include('config/config.php');


$dsn = "mysql:host=$dbHost;
        dbname=$dbName;
        charset=UTF8";


$pdo = new PDO($dsn, $dbUser, $dbPass);

/**
 * Maak een select-query die alle gegevens uit de tabel
 * HoogsteAchtbaanVanEuropa haalt. Sorteer op hoogte aflopend
 */
$sql = "SELECT HAVE.Id
               ,HAVE.Rollercoaster
               ,HAVE.AmusementPark
               ,HAVE.Country
               ,HAVE.Topspeed
               ,HAVE.Height
               ,DATE_FORMAT(HAVE.YearOfConstruction, '%d-%m-%Y') AS YOFC
        FROM Rollercoaster AS HAVE
        ORDER BY HAVE.Height DESC";

/**
 * Met de method prepare van het PDO-Object maak je de sql-query
 * klaar voor het PDO-Object om uitgevoerd te worden. De geprepareerde
 * sql-query stoppen we in een variabele $statement
 */
$statement = $pdo->prepare($sql);

/**
 * We voeren nu de geprepareerde sql-query uit op de database
 */
$statement->execute();

/**
 * Haal de geselecteerde records binnen als een array van objecten
 * en stop deze in de variabele $result
 */
$result = $statement->fetchAll(PDO::FETCH_OBJ);

// Toon de geselecteerde data uit de database
// var_dump($result);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">

</head>
  <body>
    <div class="container mt-3">

    <div class="row justify-content-center">
        <div class="col-8">
            <h3>Hoogste achtbanen van Europa</h3>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-8">
            
        </div>
    </div>

    <div class="row justify-content-center">
    <div class="col-8">
    
        <table class="table table-striped table-hover<?= empty($result) ? ' mb-0' : '' ?>">
            <thead>
                <th>Naam Achterbaan</th>
                <th>Naam PretPark</th>
                <th>Land</th>
                <th>Topsnelheid (km/u)</th>
                <th>hoogte (m)</th>
                <th>Bouwjaar</th>
                <th>verwijder</th>
            </thead>
            <tbody>
                <?php foreach ($result as $rollercoaster):?>
                <tr>
                    <td><?= $rollercoaster->Rollercoaster; ?></td>
                    <td><?= $rollercoaster->AmusementPark; ?></td>
                    <td><?= $rollercoaster->Country; ?></td>
                    <td><?= $rollercoaster->Topspeed; ?></td>
                    <td><?= $rollercoaster->Height; ?></td>
                    <td><?= $rollercoaster->YOFC; ?></td>
                    <td class="text-center">
    <a href="delete.php?id=<?= $rollercoaster->Id; ?>">
        <i class="bi bi-x-square text-danger"></i>
    </a>
</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (empty($result)): ?>
            <div class="alert alert-info text-center py-2 mb-0 rounded-top-0" role="alert">
                Er zijn geen achtbanen beschikbaar op dit moment
            </div>
        <?php endif; ?>
    </div>
</div>

</div>
    <!-- <h3>Hoogste Achtbanen van Europa</h3> -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
  </body>
</html>
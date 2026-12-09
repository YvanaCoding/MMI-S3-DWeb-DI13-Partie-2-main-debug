<?php

// Le code de l'exercice 3.

require('../src/VehiculeModel.php');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3 - Véhicules et BDD</title>
</head>
<body>
    <?php
        $objetId = VehiculeModel::createVehicule('Renault', 'Essence', 90, 1500, 600);
        echo $objetId
    ?>
</body>
</html>

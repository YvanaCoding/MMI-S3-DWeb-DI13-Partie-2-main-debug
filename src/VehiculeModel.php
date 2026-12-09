<?php
declare(strict_types=1);

require_once(__DIR__ . '\Model.php');

class VehiculeModel extends Model{




    public static function createVehicule($marque, $type, $puissance, $kilometrage, $autonomie):int{
        return self::insert(
            "INSERT INTO vehicule (marque, 'type', 'puissance', 'kilometrage', 'autonomie')
            VALUES (:marque, :type, :puissance, :kilometrage, :autonomie);",
            [
                "marque" => $marque,
                "type" => $type,
                "puissance" => $puissance,
                "kilometrage" => $kilometrage,
                "autonomie" => $autonomie
            ]
        );

    }

    private function saveVehicule($id){

    }

    private function getVehicule($id){

    }
}
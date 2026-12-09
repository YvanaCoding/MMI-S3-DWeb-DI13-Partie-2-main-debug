<?php
declare(strict_types=1);


abstract class Model{

    private static PDO $pdo;

    private static function getBDD():PDO{

        if(!isset(self::$pdo)){
            require_once '../config/db.inc.php';

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $dsn = /*"charset=utf8mb4;*/"host=$host;mysql:dbname=$base";
            var_dump($dsn);
            var_dump(PDO::getAvailableDrivers());
            self::$pdo = new PDO($dsn, $user, $pass); //, $options);
        }
        return self::$pdo;
    }

    protected static function query($sql, $params = []):array{
        self::getBDD();
        $query = self::$pdo->prepare($sql, $params);
        $query->execute($params);
        return $query->fetchAll();

    }

    protected static function insert($sql, $params = []):mixed{
        self::getBDD();
        $query = self::$pdo->prepare($sql, $params);
        $query->execute($params);
        return self::$pdo->lastInsertId();
    }

    protected function command($sql, $params = []):int{
        self::getBDD();
        $query = self::$pdo->prepare($sql, $params);
        $query->execute($params);
        return $query->rowCount();
    }
}

?>
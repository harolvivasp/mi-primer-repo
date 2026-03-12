<?php
// Archivo: app/models/Database.php

class Database
{
    public static function pdo(): PDO
    {
        // Usamos una variable estática para no abrir la conexión mil veces
        static $pdo = null;

        if ($pdo !== null) {
            return $pdo;
        }

        // 1. Cargamos "las llaves" de tu archivo config.php
        // Ajusta la ruta según dónde esté tu Database.php respecto a config.php
        $c = require __DIR__ . '/../../config/config.php';

        // 2. Preparamos la cadena de conexión
        $dsn = "mysql:host=" . $c['host'] . ";dbname=" . $c['db'] . ";charset=" . $c['charset'];

        try {
            // 3. ¡CONECTAMOS!
            $pdo = new PDO($dsn, $c['user'], $c['pass']);

            // Configuramos PDO para que nos avise de errores y nos dé arrays asociativos
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            // Si las llaves no funcionan (mal host, mala pass), aquí nos avisará
            die("Error de conexión en HuertaTech: " . $e->getMessage());
        }

        return $pdo;
    }
}
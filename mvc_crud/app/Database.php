<?php
// Archivo: src/Database.php (o donde guardes tus clases)

class Database
{
    public static function pdo(): PDO
    {
        // $pdo guarda el valor entre llamadas a esta función
        static $pdo = null;

        // Si ya existe la conexión, no la creamos de nuevo, la devolvemos
        if ($pdo !== null) {
            return $pdo;
        }

        // Cargamos la configuración desde la ruta de HuertaTech
        // Asegúrate de que la ruta al archivo config.php sea correcta
        $c = require __DIR__ . '/../config/config.php';

        // Creamos el DSN (cadena de conexión) para MySQL
        $dsn = "mysql:host=" . $c['host'] . ";dbname=" . $c['db'] . ";charset=" . $c['charset'];

        try {
            // Creamos la conexión PDO
            $pdo = new PDO($dsn, $c['user'], $c['pass']);

            // Configuración de seguridad y errores
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Queremos que los resultados sean siempre arrays asociativos (clave => valor)
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            // Si algo falla (ej: contraseña mal), lo detenemos con un mensaje claro
            die("Error conectando a la base de datos de HuertaTech: " . $e->getMessage());
        }

        return $pdo;
    }
}
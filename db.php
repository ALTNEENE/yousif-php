<?php
// PDO connection helper

require_once __DIR__ . '/config.php';

class DatabaseConnection {
    private $pdo;

    public function __construct() {
        $config = get_db_config();
        $db = $config['db'];

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $db['host'], $db['port'], $db['name'], $db['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $this->pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}
?>


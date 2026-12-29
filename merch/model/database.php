<?php
class Database {
    private static $dsn = 'mysql:host=localhost;dbname=fivestar';
    private static $username = '5*_user';
    private static $password = 'fivestar5*20!)';

    private static $db;

    private function __construct() {}

    public static function getDB () {
        if (!isset(self::$db)) {
            try {
                self::$db = new PDO(self::$dsn,
                                     self::$username,
                                     self::$password);
            } catch (PDOException $e) {
                $error_message = $e->getMessage();
                include('../errors/database_error.php');
                exit();
            }
        }
        return self::$db;
    }
}
?>
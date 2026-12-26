<?php
// Settings come from environment variables; the defaults suit a fresh local MySQL.
// Do not commit real credentials to this file.
define('DBHOST', getenv('DB_HOST') ?: 'localhost');
define('DBNAME', getenv('DB_NAME') ?: 'bcas');
define('DBUSER', getenv('DB_USER') ?: 'root');
define('DBPASS', getenv('DB_PASS') ?: '');
function db_connect($dbhost = DBHOST, $dbname = DBNAME , $username = DBUSER, $password = DBPASS){
    try {
        /*
        * Create the pdo object
        * host: is the host name
        * dbname: database name
        */

        $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname", $username, $password);

        return $pdo;

    } catch (PDOException $e) {
        die($e->getMessage());
    }
}
?>
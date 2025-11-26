<?php
//PDO Database Connection to MySQL
try {
    //variables for connection
    $host = 'localhost';
    $db   = 'bonda';
    $user = 'root';
    $password = '';
    $charset = 'utf8mb4';

    //Data source Name(DSN) - this tells PDO where to connect and which DB to use
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";


    // PDO options – configure behavior of the PDO connection
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch results as associative arrays by default
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Use native prepared statements (safer)
    ];


    $pdo = new PDO($dsn, $user, $password, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
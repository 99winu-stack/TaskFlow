<?php

$env = parse_ini_file(".env");

$pdo = new PDO(
    "mysql:host=" . $env["DB_HOST"] . ";dbname=" . $env["DB_NAME"],
    $env["DB_USER"],
    $env["DB_PASSWORD"]
    
);

?>
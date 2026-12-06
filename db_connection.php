<?php

$config = require '/etc/listapp/db.php';

$host = $config['host'];
$db   = $config['dbname'];
$user = $config['user'];
$pass = $config['password'];

return new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

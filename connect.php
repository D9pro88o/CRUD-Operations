<?php
$database = "mysql:host=localhost;dbname=shop";
$username = "root"; 
$password = "";

$opt=[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
$PDO = new PDO($database, $username, $password);
} catch (PDOException $e) { echo $e->getMessage();}
?>
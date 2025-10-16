<?php

$server = "localhost";
$username = "root";
$password = "";
$swiftiesdb = "swiftiesdb";

if(!extension_loaded('pdo_mysql')){
    die("Error: PDO Extension is not enabled. Check PHP Config.");
}

try{
    $pdo = new PDO("mysql:host=$server;dbname=$swiftiesdb", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}catch(PDOException $e){
    die("Connection Failed: ". $e->getMessage());
}
?>
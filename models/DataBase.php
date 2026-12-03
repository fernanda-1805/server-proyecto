<?php
    class DataBase{
public static function connection(){
    $hostname = "server-proyecto.mysql.database.azure.com";
    $port = "3306";
    $database = "db_inventory";
    $username = "adminproyecto";
    $password = "Luisafer18*";

    $options = array(
        PDO::MYSQL_ATTR_SSL_CA => 'assets/dashboard/DigiCertGlobalRootG2.crt.pem'
    );

    $pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8", $username, $password, $options);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    return $pdo;
} 
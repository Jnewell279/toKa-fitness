<?php
$host = "localhost";
$db_name = "toKa_fitness";
$db_user = "root";
$db_pass = "";

$dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";

try{
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
}
catch(PDOException $e){
    echo "Connection Failed <br> <br>";
}

?>
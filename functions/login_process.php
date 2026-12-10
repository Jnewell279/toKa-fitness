<?php
session_start();
require __DIR__ . '/../includes/db.php';

function redirect_error($msg){
    $_SESSION['error_message'] = $msg;
    $_SESSION['error_type'] = "Credentials Error";
    header("location: ../join.php");
    exit();
}
function redirect_success(){
    header("location: ../");
    exit();
}

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql
}
?>
<?php
session_start();
require __DIR__ . '/../includes/db.php';

function redirect_error($msg){
    $_SESSION['error_message'] = $msg;
    $_SESSION['error_type'] = "Credentials Error";
    header("location: ../sign_in.php");
    exit();
}
function redirect_success(){
    header("location: ../");
    exit();
}   
function check_inputs($value){
    if(FILTER_VAR($value, FILTER_VALIDATE_EMAIL)){
        echo 'work 1';
    }else{
        if(preg_match("/^(?!\s+$)[\p{L}0-9'-@]{1,255}$/u", $value)){
            echo 'work 2';
        }else{
            redirect_error("you have entered unallowed characters.");
        }
    }
}

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    check_inputs($email);
    check_inputs($password);

    $sql = "SELECT password_hash, username FROM users WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":email" => $email]);
    $hash = $stmt->fetch(PDO::FETCH_ASSOC);

    if($hash && password_verify($password, $hash['password_hash'])){
        session_regenerate_id(true); // Prevents session fixation attacks

        $_SESSION['username'] = $hash['username'];
        redirect_success();
    }else{
        redirect_error("you have entered unallowed characters.");
    }
}

?>
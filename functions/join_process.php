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

    $username = $_POST['username'];
    $password = $_POST['password'];
    $con_pass = $_POST['con_pass'];
    $email = $_POST['email'];

    if(preg_match("/^(?!\s+$)[\p{L}0-9]{1,255}$/u", $username)){
        if(preg_match("/^(?!\s+$)[\p{L}0-9]{1,255}$/u", $password)){
            if($password == $con_pass){
                if(preg_match("/^(?!\s+$)[\p{L}0-9'-@]{1,255}$/u", $email)){
                    if(FILTER_VAR($email, FILTER_VALIDATE_EMAIL)){

                        $sql_e = "SELECT email from users";
                        $stmt_e = $pdo->prepare($sql_e);
                        $stmt_e->execute([]);
                        $row = $stmt_e->fetchAll(PDO::FETCH_ASSOC);//might break

                        foreach($row as $row){
                            if($row['email'] == $email){
                                redirect_error("This email already exists: Please enter a different email.");
                            }
                            }

                        $pass_hash = password_hash($password, PASSWORD_DEFAULT);

                        $sql = "INSERT INTO users(username, password_hash, email) VALUES (:username, :password_hash, :email)";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([
                            ":username" => $username,
                            ":password_hash" => $pass_hash,
                            ":email" => $email
                        ]);
                        $_SESSION['username'] = $username;
                        redirect_success();
    }else{
        redirect_error("You have entered unallowed characters.");
    }
    }else{
        redirect_error("You have entered unallowed characters.");
    }
    }else{
        redirect_error("Your passwords do not match.");
    }
    }else{
        redirect_error("You have entered unallowed characters.");
    }
    }else{
        redirect_error("You have entered unallowed characters.");
    }
    
}
?>
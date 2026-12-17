<?php
session_start();
require __DIR__ . "/../includes/db.php";

function redirect_error($msg) {
    $_SESSION['pt_booking_message'] = $msg;
    $_SESSION['type'] = "Credentials Error";
    header("location: ../pt_book.php");
    exit();
}

function redirect_success() {
    header("location: ../");
    exit();
}

function check_is_there($value, $field_name) {
    if (!$value) {
        redirect_error("Invalid or missing " . $field_name);
    }
}

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $email = $_POST['email'] ?? '';
    $class_name = $_POST['class_name'] ?? '';
    $capacity = $_POST['capacity'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $starts_at = $_POST['starts_at'] ?? '';
    $price = $_POST['price'] ?? '';

    check_is_there($email, 'user email');
    check_is_there($class_name, 'class name');
    check_is_there($capacity, 'class capacity');
    check_is_there($duration, 'class duration');
    check_is_there($starts_at, 'start time');
    check_is_there($price, 'class price');

    if(filter_var($email, FILTER_VALIDATE_EMAIL)){
        $sql_e = "SELECT user_id FROM users WHERE email=:email";
        $stmt_e = $pdo->prepare($sql_e);
        $stmt_e->execute([":email"=>$email]);
        $row_e = $stmt_e->fetch(PDO::FETCH_ASSOC);

        $sql_c = "INSERT INTO class_sessions(class_name, capacity, starts_at) VALUES (:class, :capacity, :start)";
        $stmt_c = $pdo->($sql_c);
        $stmt_c->execute([
            ":class"=>$class_name,
            ":capacity"=>$capacity,
            ":start"=>$starts_at
        ]);

        $sql_a = "SELECT class_session_id FROM class_sessions WHERE class_name=:class";
        $stmt_a = $pdo->prepare($sql_a);
        $stmt_a->execute([":class"=>$class_name]);
        $row_a = $stmt->fetch(PDO::FETCH_ASSOC);

        $sql_p = "INSERT INTO pt_slots(user_id,/* class_session_id,*/ duration, price) VALUES (;user, /*:class,*/ :duration, :price)";
        $stmt_p = $pdo->prepare($sql);
        $stmt_p->execute([
            ":user"=>$row_e['user_id'],
            //":class"=>$row_a['class_session_id'],  need to get foreign key working and select it from the db
            ":duration"=>$duration,
            ":price"=>$price
        ]);
    }else{
        redirect_error("Your email is invalid or incorrectly formated")
    }
}
?>
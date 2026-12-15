<?php 
session_start();
require __DIR__ . "/../includes/db.php";

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $email = $_POST['email'];
    $class = $_POST['class'];
    $time = $_POST['time'];

    $sql_e = "SELECT user_id FROM users where email=:email";
    $stmt_e = $pdo->prepare($sql_e);
    $stmt_e->execute([":email" => $email]);
    $row_e = $stmt_e->fetch(PDO::FETCH_ASSOC);

    $sql_t = "SELECT pt_slot_id FROM pt_slots where starts_at=:time";
    $stmt_t = $pdo->prepare($sql_t);
    $stmt_t->execute([":time" => $time]);
    $row_t = $stmt_t->fetch(PDO::FETCH_ASSOC);

    $sql_c = "SELECT class_session_id FROM class_sessions where class_name=:class";
    $stmt_c = $pdo->prepare($sql_c);
    $stmt_c->execute([":class" => $class]);
    $row_c = $stmt_c->fetch(PDO::FETCH_ASSOC);

    $sql = "INSERT INTO bookings(user_id, class_session_id, pt_slot_id) VALUES (:user, :class, :time)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":user" => $row_e['user_id'],
        ":time" => $row_t['pt_slot_id'],
        ":class" => $row_c['class_session_id']
    ]);
}
?>
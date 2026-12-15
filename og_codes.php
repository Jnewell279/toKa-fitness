<?php 
session_start();
require __DIR__ . "/../includes/db.php";

function redirect_error($msg){
    $_SESSION['join_message'] = $msg;
    $_SESSION['type'] = "Credentials Error";
    header("location: ../book.php");
    exit();
}
function redirect_success(){
    header("location: ../");
    exit();
}
function check_is_there($value){
    if (!$value){
        redirect_error("This is not an accepted value:" . $value);
        exit();
    }
}
//for further down
$count = 0;

if($_SERVER['REQUEST_METHOD'] === "POST"){

if(filter_var($email, FILTER_VALIDATE_EMAIL)){
    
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
    
    check_is_there($row_e);
    check_is_there($row_t);
    check_is_there($row_c);


    

        $sql_b = "SELECT * FROM bookings where class_session_id=:class";
        $stmt_b = $pdo->prepare($sql_b);
        $stmt_b->execute([":class"=>$row_c['class_session_id']]);
        $row_b = $stmt_b->fetchAll(PDO::FETCH_ASSOC);

        foreach($row_b as $row){
            if($row['user_id'] == $row_e['user_id']){
                redirect_error("You are already booked into this class");
            }else{   
                $sql_a = "SELECT capacity FROM class_sessions WHERE class_session_id=:class";
                $stmt_a = $pdo->prepare($sql_a);
                $stmt_a->execute([":class"=>$row_c["class_session_id"]]);
                $row_a = $stmt_a->fetch(PDO::FETCH_ASSOC);
                
                foreach($row_a as $row){
                    $count ++;
                }if($count == $row_a['capacity']){
                    redirect_error("This class is already full.");
                }else{
                    $sql = "INSERT INTO bookings(user_id, class_session_id, pt_slot_id) VALUES (:user, :class, :time)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ":user" => $row_e['user_id'],
                        ":time" => $row_t['pt_slot_id'],
                        ":class" => $row_c['class_session_id']
                    ]);

                    redirect_success();
                }

            }
        }
    }

    

    
}
?>
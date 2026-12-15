<?php 
session_start();
require __DIR__ . "/../includes/db.php";

function redirect_error($msg) {
    $_SESSION['booking_message'] = $msg;
    $_SESSION['type'] = "Credentials Error";
    header("location: ../book.php");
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

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email = $_POST['email'] ?? '';
    $class = $_POST['class'] ?? '';
    $time  = $_POST['time'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        redirect_error("Please enter a valid email address.");
    }

    // 1. Fetch User, Time Slot, and Class details
    $stmt_e = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
    $stmt_e->execute([":email" => $email]);
    $row_e = $stmt_e->fetch(PDO::FETCH_ASSOC);

    $stmt_t = $pdo->prepare("SELECT pt_slot_id FROM pt_slots WHERE starts_at = :time");
    $stmt_t->execute([":time" => $time]);
    $row_t = $stmt_t->fetch(PDO::FETCH_ASSOC);

    $stmt_c = $pdo->prepare("SELECT class_session_id, capacity FROM class_sessions WHERE class_name = :class");
    $stmt_c->execute([":class" => $class]);
    $row_c = $stmt_c->fetch(PDO::FETCH_ASSOC);
    
    // Validate that all three exist in the database
    check_is_there($row_e, "user email");
    check_is_there($row_t, "time slot");
    check_is_there($row_c, "class");

    // 2. Get ALL existing bookings for this class (using fetchAll)
    $stmt_b = $pdo->prepare("SELECT user_id FROM bookings WHERE class_session_id = :class");
    $stmt_b->execute([":class" => $row_c['class_session_id']]);
    $bookings = $stmt_b->fetchAll(PDO::FETCH_ASSOC);

    // 3. Check if user is already booked
    foreach ($bookings as $booking) {
        if ($booking['user_id'] == $row_e['user_id']) {
            redirect_error("You are already booked into this class.");
        }
    }

    // 4. Check if the class is full
    if (count($bookings) >= $row_c['capacity']) {
        redirect_error("This class is already full.");
    }

    // 5. Insert the new booking, THEN redirect
    $sql = "INSERT INTO bookings (user_id, class_session_id, pt_slot_id) VALUES (:user, :class, :time)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":user"  => $row_e['user_id'],
        ":class" => $row_c['class_session_id'],
        ":time"  => $row_t['pt_slot_id']
    ]);

    redirect_success();
}
?>

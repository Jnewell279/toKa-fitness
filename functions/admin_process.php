<?php
$sql = "SELECT role FROM users WHERE username=:user";
$stmt = $pdo->prepare($sql);
$stmt->execute([":user"=>$_SESSION['username']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if($row && $row['role'] == "admin"){
    $_SESSION['admin'] = $row['role'];
    echo '<<button class="flex_center border button_width button_box half_height"><a href = "admin.php">Admin</a></button>';
}
?>
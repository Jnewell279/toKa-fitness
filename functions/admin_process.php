<?php
session_start();

$sql = "SELECT role FROM users WHERE username=:user";
$stmt = $pdo->prepare($sql);
$stmt->execute([":user"=>$_SESSION['username']]);
?>
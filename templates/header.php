<?php
include __DIR__ . "/../includes/db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <title><?php echo $page_title . " - " . $site_name; ?></title>
</head>
<body>
    <div class="header_height margin_b">
    <?php require __DIR__ . '/../templates/nav.php'?>
    </div>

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
    <div></div><!--copying-->
    <div class="grid_third border grid_col_gap header_height margin_b">
        <div class="grid_third ">
            <div class="flex_center">logo</div>
            <div class="flex_center">home</div>
            <div class="flex_center">content</div>
        </div>
        <div class = "grid_third">
            <div class="flex_center_left flex_center">plans</div>
            <div class="flex_center_left flex_center">book</div>
            <div class="flex_center_left flex_center">community</div>
        </div>
        <div class="grid_third">
            <div class="flex_center">search</div>
            <div class="flex_center">sign in</div>
            <div class="flex_center">join free</div>
        </div>
    </div>
    

<link rel="stylesheet" href="/assets/css/styles.css">
<div class="grid_third border grid_col_gap full_height margin_b">
        <div class="grid_third ">
            <button class="flex_center border button_width button_box half_height margin_t">logo</button>
            <button class="flex_center border button_width button_box half_height margin_t"><a href = "index.php">Home</a></button>
            <button class="flex_center border button_width button_box half_height margin_t">content</button>
        </div>
        <div class = "grid_third">
            <button class="flex_center border button_width button_box half_height margin_t">plans</button>
            <button class="flex_center border button_width button_box half_height margin_t"><a href="booking.php" class="flex_center">Book</a></button>
            <button class="flex_center border button_width button_box half_height margin_t">community</button>
        </div>
        <div class="grid_third">
            <button class="flex_center border button_width button_box half_height margin_t">search</button>
            <div> 
            <?php
                if(isset($_SESSION['admin'])){
                    require __DIR__ . '/../functions/admin_process.php';
                }else{
                    if(isset($_SESSION['username'])){
                        echo '<button class="flex_center border button_width button_box half_height margin_t"><a href = "account.php">Account</a></button>';
                    }else{
                        echo '<button class="flex_center border button_width button_box half_height margin_t"><a href = "sign_in.php">Sign in</a></button>';
                    }
                }
            ?>
            </div>
            <div>
            <?php
                if(isset($_SESSION['username'])){
                    echo '<button class="flex_center border button_width button_box half_height margin_t"><a href="functions/signout_process.php">Sign Out</a></button>';
                }else{
                    echo '<button class="flex_center border button_width button_box half_height margin_t"><a href = "join.php">Join Free</a></button>';
                }
            ?>
            </div>
            <?php
            ?>
        </div>
    </div>
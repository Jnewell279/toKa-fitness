<div class="grid_third border grid_col_gap header_height margin_b">
        <div class="grid_third ">
            <div class="flex_center">logo</div>
            <div class="flex_center"><a href = "index.php">Home</a></div>
            <div class="flex_center">content</div>
        </div>
        <div class = "grid_third">
            <div class="flex_center_left flex_center">plans</div>
            <div class="flex_center_left flex_center">book</div>
            <div class="flex_center_left flex_center">community</div>
        </div>
        <div class="grid_third">
            <div class="flex_center">search</div>
            <div> <?php if(isset($_SESSION['username'])){
                echo $_SESSION['username'] . '<div class="flex_center">account</div>';
            }else{
                echo '<div class="flex_center"><a href = "sign_in.php">Sign in</a></div>';
            }
                ?>
            </div>
            <div><?php if(isset($_SESSION['username'])){
                echo '<div class="flex_center"><a href="functions/signout_process.php">Sign Out</a></div>';
            }else{
                echo '<div class="flex_center"><a href = "join.php">Join Free</a></div>';
            }
                ?>
            </div>
        </div>
    </div>
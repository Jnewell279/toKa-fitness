<div class="grid_third">
    <div></div>
    <div class="">
        <div class="full_width header_height flex_center margin_b">
            <div class="border error_box full_height flex_center">
                <?php
                if( isset($_SESSION['join_message'])){
                    echo $_SESSION['join_message'];
                }
                ?>
            </div>
        </div>


        <form class="flex_center_left flex_col set_height" method="post" action="functions/join_process.php">
            <p><label>Username Allowed characters(a-z A-Z 0-9)</label>
                <input placeholder="username" type="text" name="username" required class="full_width"></p>
            <p><label>Email</label>
                <input placeholder="email@email.com" type="text" name="email" required class="full_width"></p>
            <p><label>Password Allowed characters(a-z A-Z 0-9)</label>
                <input placeholder="password" type="password" name="password" required class="full_width"></p>
            <p><label>Confirm Password</label>
                <input placeholder="password" type="password" name="con_pass" required class="full_width"></p>
            <input class="flex_center margin_center" type="submit" value="Join">
        </form>
    </div>
    <div></div>
</div>
<div class="quarter_width flex_center error_box header_height ">
    <?php
    if( isset($_SESSION['message'])){
        echo $_SESSION['message'];
    }
    ?>
</div>

<form class="flex_center flex_col set_height" method="post" action="functions/join_process.php">
    <p><label>Username</label>
        <input placeholder="username" type="text" name="username" required></p>
    <p><label>Email</label>
        <input placeholder="email@email.com" type="text" name="email" required></p>
    <p><label>Password</label>
        <input placeholder="password" type="password" name="password" required></p>
    <p><label>Confirm Password</label>
        <input placeholder="password" type="password" name="con_pass" required></p>
    <input type="submit" value="Join">
</form>
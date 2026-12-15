<div class="grid_third">
    <div></div>
    <div class="full_height">
        <?php if (isset($_SESSION['login_message'])): ?>
            <div class="full_width header_height flex_center margin_b">
                <div class="border error_box full_height flex_center">
                    <?= htmlspecialchars($_SESSION['login_message']) ?>
                </div>
            </div>
        <?php endif; ?>


        <form class="flex_center_left flex_col set_height" method="post" action="functions/login_process.php">
            <p><label>Email</label>
                <input placeholder="email@email.com" type="text" name="email" required class="full_width"></p>
            <p><label>Password Allowed characters(a-z A-Z 0-9)</label>
                <input placeholder="password" type="password" name="password" required class="full_width"></p>
            <input class="flex_center margin_center" type="submit" value="login">
        </form>
    </div>
    <div></div>
</div>
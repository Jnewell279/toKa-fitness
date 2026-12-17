<div class="grid_third">
    <div></div>
    <div class="">
        <div class="full_width header_height flex_center margin_b">
            <?php if (isset($_SESSION['pt_booking_message'])): ?>
                <div class="full_width full_height flex_center margin_b">
                    <div class="border error_box full_height flex_center">
                        <?= htmlspecialchars($_SESSION['pt_booking_message']) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>


        <form class="flex_center_left flex_col set_height" method="post" action="functions/pt_book_process.php">
            <p><label>Email</label>
                <input placeholder="email@email.com" type="text" name="email" required class="full_width"></p>
            <p><label>Session name (a-z A-Z)</label>
                <input placeholder="Session name" type="text" name="class_name" required class="full_width"></p>
            <p><label>Capacity</label>
                <input placeholder="Capacity" type="text" name="capacity" required class="full_width"></p>
            <p><label>Duration (minutes)</label>
                <input placeholder="60" type="int" name="duration" required class="full_width"></p>
            <p><label>Start time</label>
                <input placeholder="12/03/2026" type="date" name="starts_at" required class="full_width"></p>
            <p><label>Price (in GBP)</label>
                <input placeholder="£100" type="float" name="price" required class="full_width"></p>
            <input class="flex_center margin_center" type="submit" value="create class">
        </form>
    </div>
    <div></div>
</div>
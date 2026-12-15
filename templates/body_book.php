<div class="grid_third">
    <div></div>
    <div class="full_height">
        <div class="full_width header_height flex_center margin_b">
            <?php if (isset($_SESSION['booking_message'])): ?>  
                <div class="border error_box full_height flex_center">
                    <?= htmlspecialchars($_SESSION['booking_message']) ?>
                </div>
        
            <?php endif; ?>
        </div>

        <form method="post" action="functions/book_process.php" class="set_height margin_bb">
            <p>
                <label>Available slots</label>
                <input list="trainer_times" placeholder="times" type="text" name="time" class="">
                    <datalist id="trainer_times">
                        <?php 
                        $sql="SELECT * FROM pt_slots";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([]);
                        $row = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach($row as $row){
                            $slot = htmlspecialchars($row['starts_at'], ENT_QUOTES, 'UTF-8');
                            echo "<option value=\"{$slot}\">";
                        }
                        ?>
                    </datalist> 
            </p>
            <p>
                <label>Available classes</label>
                <input list="classes" placeholder="classes" type="text" name="class" class="">
                    <datalist id="classes">
                        <?php 
                        $sql="SELECT * FROM class_sessions";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([]);
                        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach($classes as $class_name){
                            $class = htmlspecialchars($class_name['class_name'], ENT_QUOTES, 'UTF-8');
                            echo "<option value=\"{$class}\">";
                        }
                        ?>
                    </datalist> </p>
            <p>
                <label>Email</label>
                <input placeholder="email@email.com" type="text" name="email" class=""></p>

            <input type="submit" value="Sign in">
        </form>
    </div>
    <div></div>
</div>
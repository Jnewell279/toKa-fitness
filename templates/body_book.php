<form method="post" action="/function/book_process.php" class="">
    <p>
        <label>Available slots</label>
        <input list="trainer_times" placeholder="" type="text" name="start_at" class="">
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
        <input list="classes" placeholder="" type="text" name="start_at" class="">
            <datalist id="classes">
                <?php 
                foreach($row as $row){
                    $class = htmlspecialchars($row['class_name'], ENT_QUOTES, 'UTF-8');
                    echo "<option value=\"{$slot}\">";
                }
                ?>
            </datalist> </p>
    <p>
        <label>Email</label>
        <input placeholder="" type="" name="" class=""></p>
</form>
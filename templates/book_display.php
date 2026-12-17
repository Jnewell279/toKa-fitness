<div class=""></div>
<div class="book_display_grid triple_height grid_row_gap margin_b">
    <div class="margin_b full_height">
    <div  class="grid_pair set_height margin_b">
        <div class="overflow full_height">
            <?php
            $stmt = $pdo->query('SELECT class_name, starts_at, capacity FROM class_sessions');
            ?>

            <div class="card-grid">
                <?php foreach ($stmt as $row): ?> <!--reads the database and assigns it to $row in a loop with the other code-->
                    <article class="card">
                        <h3><?= htmlspecialchars($row['class_name']) ?></h3><!--htmlspecialchars simply makes any code that could be html not-->
                        <div class="grid_third">
                            <div>
                                <p>Starting time:</p>
                                <?= htmlspecialchars($row['starts_at']) ?>
                            </div>
                            <div>
                                <p>Capacity</p><!--needs to show how many spaces are left in the future-->
                                <?= htmlspecialchars($row['capacity']) ?>
                            </div>
                            <div></div>
                        </div>
                        <a href="book.php" class="">Book now</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid_row_pair grid_row_gap">
            <div class="border grid_row_three full_height">
                <div class="Book now"></div>
                <div class=""><button><a href="book.php">book now</a></button></div>
                <div class=""></div>
            </div>

            <div class="border grid_row_three full_height">
                <div class=""></div>
                <div class="">
                    <?php
                    if(isset($_SESSION['username'])){
                        $sql_a = "SELECT * FROM users WHERE username=:user";
                        $stmt_a = $pdo->prepare($sql_a);
                        $stmt_a->execute([':user'=>$_SESSION["username"]]);
                        $row_a = $stmt_a->fetchAll(PDO::FETCH_ASSOC);

                        if ($row_a && $row_a["role"] == "trainer"){
                            echo '<button><a href="pt_book.php">make a class now</a></button>';
                        }else{
                            echo "some thing is going to go here don't know yet";
                        }
                        
                    }
                    ?>
                </div>
                <div class=""></div>
            </div>

        </div>
    </div>
</div>
<?php 
    require_once "Classes/User.php";
    require_once "classes/db.php";
    
    require_once "Partials/header.php";

$db = new class extends Database {}; 
$pdo = $db->pdo;


$FilmsQuery = "SELECT * FROM Films";
$FilmsRes = $pdo->query($FilmsQuery);
$Films = $FilmsRes->fetchAll(PDO::FETCH_ASSOC);

?>
<main>
    
    <script src="Javascript/Filter.js "defer></script>
<section class="new-items">
            <h2>onze films</h2>
            <article class="search wrapper">
                <label for="search">zoek </label>
                <input type="search" id="search">
            </article>
            
            

            <?php foreach ($Films as $film): ?>
                <article class="movie-list">
                <div class="movie-card">
                    <img src="">
                    <h3><?= ($film['Naam']) ?></h3>
                    <p class="genre"><?= ($film['Genre']) ?></p>
                </div>
                <?php endforeach; ?>

                
            </article>
        </section>


</main>

<?php 
require_once "Partials/footer.php";
?>
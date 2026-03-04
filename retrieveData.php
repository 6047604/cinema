<?php 

require_once 'classes/Movies.php';
$movie = new Movie();

?>

    <?php echo json_encode($movie ->getMovies()) ?>
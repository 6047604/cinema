<?php 
require_once 'db.php';
class  Movie extends Database{
   public $Movie;
  public function getMovies(){
    $sql = 'select * from films';
    $result = $this->pdo->query($sql);
    return $result->fetchAll();
    }
  
}


?>
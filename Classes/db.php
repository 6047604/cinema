 <?php 

 abstract class Database{

   public $pdo;

   public function __construct()
   {
      $host = "localhost";
      $dbname = "mbocinema";
      $username = "root";
      $password = "!357Zcbm!";

      try {
         $this->pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            
         $this->pdo->setAttribute(pdo::ATTR_ERRMODE, pdo::ERRMODE_EXCEPTION);   
         $this->pdo->setAttribute(pdo::ATTR_DEFAULT_FETCH_MODE, pdo::FETCH_OBJ); 
      } catch (PDOException $e) {
         echo "foutmelding: " . $e->getMessage();
      }

   }

  
}


?>
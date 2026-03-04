<?php  


require_once "db.php";

class User extends Database{



public function login(){
    try { 
        //Haal de gebruiker op
        $query = "SELECT * FROM users WHERE Name = :username";
        $statement = $this->pdo->prepare($query);
        $statement->bindParam(':username', $_POST['username']);
        $statement->execute();

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($_POST['password'], $user['Password'])) {
            // Wachtwoord klopt
            $_SESSION['uname'] = $_POST['username'];
            header("Location: index.php");
            exit;
        } else {
            echo "Niet ingelogd: verkeerde gebruikersnaam of wachtwoord.";
        }

    } catch (PDOException $e) {
        echo "Foutmelding: " . $e->getMessage();
    }
}

public function Registreren(){
     try {
            //hash wachtwoord
        $hashedpassword = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => 12]);

 $query = "INSERT INTO users (Name, Password) VALUES( :username , :password )";
 $statement = $this->pdo->prepare($query);
 $statement->bindParam(':username', $_POST['username']);
 $statement->bindParam(':password', $hashedpassword);
 $statement->execute();

 $result = $statement->fetchAll();


} catch (PDOException $e) {
    echo "foutmelding: " . $e->getMessage();
}
}

}

$user = new User();

?>
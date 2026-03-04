<?php 
require_once "Classes/User.php";
include_once 'Partials/header.php';
require_once 'classes/db.php';

$db = new class extends Database {}; 
$pdo = $db->pdo;

if (isset($_POST['usubmit'])) {

    $current_username = $_POST['username'];
    $new_username = $_POST['new-username'];

    try {
        $query = "UPDATE users 
                  SET Name = :new_username 
                  WHERE Name = :current_username";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':current_username', $current_username);
        $stmt->bindParam(':new_username', $new_username);

        if ($stmt->execute()) {
            $_SESSION['uname'] = $new_username;
            echo "Gebruikersnaam is aangepast";
        }

    } catch (PDOException $e) {
        echo "Foutmelding: " . $e->getMessage();
    }
}
if (isset($_POST['psubmit'])) {

    $current_password = $_POST['password'];
    $new_password = $_POST['new-password'];

    try {
        $query = "SELECT password FROM users WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $_SESSION['id']);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_OBJ);

        if ($row && password_verify($current_password, $row->wachtwoord)) {

            $newHash = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $pdo->prepare("UPDATE users 
                                     SET password = :new_password 
                                     WHERE id = :id");
            $update->bindParam(':new_password', $newHash);
            $update->bindParam(':id', $_SESSION['id']);

            if ($update->execute()) {
                echo "Wachtwoord is aangepast";
            } else {
                echo "Kon wachtwoord niet aanpassen.";
            }

        } else {
            echo "Huidig wachtwoord is onjuist.";
        }

    } catch (PDOException $e) {
        echo "Foutmelding: " . $e->getMessage();
    }
}
?>


<body>
<main>
 

<section class="profiel">
    <strong class="welkom">Welkom <?php echo htmlspecialchars($_SESSION['uname']); ?></strong>
    <article class="gegevens">
        <p>Gebruikersnaam aanpassen</p>
        <form action="" method="post">
            <label for="username">Huidige gebruikersnaam</label><br>
            <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['uname']); ?>"><br><br>
            <label for="new-username">Nieuwe gebruikersnaam</label><br>
            <input type="text" name="new-username" new-placeholder="Nieuw gebruikersnaam"><br><br>
            <input type="submit" name="usubmit" value="update">
        </form>
        <p>Wachtwoord aanpassern</p>
        <form action="" method="post">
            <label for="username">gebruikersnaam</label><br>
            <input type="text" name="username" value="<?php echo htmlspecialchars($_SESSION['uname']); ?>"><br><br>
            <label for="password">Huidige wachtwoord</label><br>
            <input type="password" name="password" placeholder="Huidige wachtwoord"><br><br>
            <label for="new-password">Nieuwe wachtwoord</label><br>
            <input type="password" name="new-password" placeholder="Nieuwe wachtwoord"><br><br>
            <input type="submit" name="psubmit" value="update">
        </form>
    </article>
    </section>
    <main>
</body>
<?php require_once "Partials/footer.php"; ?>
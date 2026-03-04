<?php
class Reservering {
    protected $naam;
    protected $email;

    public function __construct($naam, $email) {
        $this->naam = $naam;
        $this->email = $email;
    }

    public function getNaam() {
        return $this->naam;
    }

    public function getEmail() {
        return $this->email;
    }
}
class BioscoopReservering extends Reservering {
    private $film;
    private $stoel;

    public function __construct($naam, $email, $film, $stoel) {
        parent::__construct($naam, $email);
        $this->film = $film;
        $this->stoel = $stoel;
    }

    public function getFilm() {
        return $this->film;
    }

    public function getStoel() {
        return $this->stoel;
    }
}

$reservering = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $naam = htmlspecialchars($_POST["naam"]);
    $email = htmlspecialchars($_POST["email"]);
    $film = htmlspecialchars($_POST["film"]);
    $stoel = htmlspecialchars($_POST["stoel"]);

    if ($naam && $email && $film && $stoel) {
        $reservering = new BioscoopReservering($naam, $email, $film, $stoel);
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Bioscoop Reservering</title>
</head>
<body>

<h2>Bioscoop Reservering</h2>

<?php if ($reservering === null): ?>

<form method="post">
    Naam:<br>
    <input type="text" name="naam"><br><br>

    E-mail:<br>
    <input type="email" name="email"><br><br>

    Film:<br>
    <select name="film">
        <option value="">Kies een film</option>
        <option value="Dune">Dune</option>
        <option value="Avatar">Avatar</option>
    </select><br><br>

    Stoel:<br>
    <select name="stoel">
        <option value="">Kies een stoel</option>
        <option value="A1">A1</option>
        <option value="A2">A2</option>
        <option value="A3">A3</option>
    </select><br><br>

    <button type="submit">Reserveren</button>
</form>

<?php else: ?>

<h3>Reservering bevestigd 🎟️</h3>
<p><strong>Naam:</strong> <?= $reservering->getNaam(); ?></p>
<p><strong>E-mail:</strong> <?= $reservering->getEmail(); ?></p>
<p><strong>Film:</strong> <?= $reservering->getFilm(); ?></p>
<p><strong>Stoel:</strong> <?= $reservering->getStoel(); ?></p>

<?php endif; ?>

</body>
</html>
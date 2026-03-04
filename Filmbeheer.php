<?php 
require_once "Classes/Movies.php";
require_once "Classes/User.php";
require_once 'Partials/header.php';
require_once 'classes/db.php';

$db = new class extends Database {}; 
$pdo = $db->pdo;

if (isset($_POST['submit'])) {
    $naam = $_POST['naam'];
    $genre = $_POST['genre'];
    $zaal = $_POST['zaal'];

    try {
        $query = "INSERT INTO films (Naam, Genre, zaal)
                  VALUES (:naam, :genre, :zaal)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':naam' => $naam,
            ':genre' => $genre,
            ':zaal' => $zaal
        ]);

        header("Location: filmbeheer.php?success=1");
        exit;

    } catch (PDOException $e) {
        echo "foutmelding: " . $e->getMessage();
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete']; 
    try {
        $stmt = $pdo->prepare("DELETE FROM films WHERE ID = :ID");
        $stmt->execute([':ID' => $id]);
        header("Location: filmbeheer.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        echo "Fout bij verwijderen: " . $e->getMessage();
    }
}
$editFilm = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM films WHERE ID = :id");
        $stmt->execute([':id' => $id]);
        $editFilm = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Fout bij ophalen: " . $e->getMessage();
    }
}

if (isset($_POST['usubmit'])) {

    $id    = $_POST['id'];
    $naam  = $_POST['naam'];
    $genre = $_POST['genre'];
    $zaal  = $_POST['zaal'];

    try {
        $stmt = $pdo->prepare(
            "UPDATE films 
             SET Naam = :naam, Genre = :genre, zaal = :zaal
             WHERE ID = :id"
        );

        $stmt->execute([
            ':naam' => $naam,
            ':genre' => $genre,
            ':zaal' => $zaal,
            ':id' => $id
        ]);

        header("Location: filmbeheer.php?updated=1");
        exit;

    } catch (PDOException $e) {
        echo "Fout bij update: " . $e->getMessage();
    }
}


$FilmsQuery = "SELECT * FROM films";
$FilmsRes = $pdo->query($FilmsQuery);
$Films = $FilmsRes->fetchAll(PDO::FETCH_ASSOC);

?>
<main>
<table class="film-table">
  <thead>
      <tr>
          <th>Naam</th>
          <th>Genre</th>
          <th>Zaal</th>
      </tr>
  </thead>
  <tbody>
      <?php foreach ($Films as $film): ?>
      <tr>
          <td><?= htmlspecialchars($film['Naam']) ?></td>
          <td><?= htmlspecialchars($film['Genre']) ?></td>
          <td><?= htmlspecialchars($film['zaal']) ?></td>
          <td class="actions">
              <a href="filmbeheer.php?edit=<?= $film['ID'] ?>" class="edit">Edit</a>
              <a href="filmbeheer.php?delete=<?= $film['ID'] ?>" class="delete"
                 onclick="return confirm('Weet je zeker dat je dit wilt verwijderen?');">Delete</a>
          </td>
      </tr>
      <?php endforeach; ?>
  </tbody>
</table>

<h2>Nieuwe film toevoegen</h2>

<form action="#" method="post">

    <label>Naam</label>
    <input type="text" name="naam" required>

    <label>Genre</label>
    <input type="text" name="genre" required>

    <label>Zaal</label>
    <input type="text" name="zaal" required>

    <button type="submit" name="submit">Opslaan</button>
</form>

<?php if ($editFilm): ?>
<section class="film-edit">
    <h2>Film bewerken</h2>

    <form action="" method="post">

        <input type="hidden" name="id" value="<?= $editFilm['ID'] ?>">

        <label>Naam</label>
        <input type="text" name="naam" value="<?= htmlspecialchars($editFilm['Naam']) ?>" required>

        <label>Genre</label>
        <input type="text" name="genre" value="<?= htmlspecialchars($editFilm['Genre']) ?>" required>

        <label>Zaal</label>
        <input type="text" name="zaal" value="<?= htmlspecialchars($editFilm['zaal']) ?>" required>

        <button type="submit" name="usubmit">Update film</button>
        <a href="filmbeheer.php">Annuleren</a>
    </form>
</section>
<?php endif; ?>


</main>


<?php require_once "Partials/footer.php"; ?>
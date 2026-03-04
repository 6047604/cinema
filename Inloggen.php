 <?php
    require_once 'Partials/header.php';
    // require_once 'Partials/db.php';
    require_once 'Classes/User.php';

if (isset($_POST['submit']))
{ 

   $user->login();

}
 ?>

 <main>
    <form class="inloggen" action="" method="post">
        <input type="text" name="username" placeholder= "username">
        <input type="password" name="password" placeholder="password">
        <input type="submit" name="submit" value="inloggen">
    </form>
</main>

 <?php
require_once 'Partials/footer.php';
?>

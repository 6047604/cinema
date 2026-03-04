<?php

require_once 'Partials/header.php';
require_once 'Classes/User.php';

if (isset($_POST['submit']))
{ 
   

   $user->Registreren();

}

 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form class="inloggen" action="" method="post">
        <input type="text" name="username" placeholder= "username">
        <input type="password" name="password" placeholder="password">
        <input type="submit" name="submit" value="registreer">
    </form>

     <?php
require_once 'Partials/footer.php';
?>

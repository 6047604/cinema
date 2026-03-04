<?php session_start(); ?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MBO Cinema</title>
    <link rel="stylesheet" href="Css/styles.css">
    <script src="Javascript/classes.js" type= "module" defer></script>
    <script src="Javascript/Movies.js" type= "module" defer></script>
     <script type= "module" src="Javascript/classes.js" defer></script>

</head>
<body>
    <header>
         <article class="logo">
                <img src="" alt="logo">
            </article>
        <nav>
            <a href="index.php">Home</a>
            <a href="Films.php">Films</a>
            <a>Mijn reseveringen</a>
            <!-- <a>over ons</a>
            <a>contact</a> -->
            <?php if(!isset($_SESSION['uname'])){ ?><a href="Inloggen.php">Inloggen</a>
            <a href="Registreren.php">Registreer</a><?php } ?>
            <?php if(isset($_SESSION['uname'])){ ?>
                <a href="Filmbeheer.php">films beheren</a>
                <a href="Profiel.php">Profiel</a>
                <a href="Uitloggen.php">Uitloggen</a><?php } ?>
        </nav>
    </header>
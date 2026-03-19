<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<h1>Welkom <?php echo $_SESSION['user']; ?>!</h1>

<p>Je bent ingelogd.</p>

<a href="logout.php">Uitloggen</a>
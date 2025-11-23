<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

$username = $_SESSION['username'];
$choix = isset($_GET['choix']) ? intval($_GET['choix']) : 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Flavors&display=swap" rel="stylesheet">
    <title>Histoire interactive</title>
</head>
<body>
    <div class="container-histoire">
        <div class="cadre-histoire">
            <?php
            if ($choix === 1) {
                require "template/partials/choix1.php";
            } else if ($choix === 2) {
                require "template/partials/choix2.php";
            } else if ($choix === 3) {
                require "template/partials/choix3.php";
            } else if ($choix === 4) {
                require "template/partials/choix4.php";
            } else if ($choix === 5) {
                require "template/partials/choix5.php";
            } else if ($choix === 6) {
                require "template/partials/choix6.php";
            } else if ($choix === 7) {
                require "template/partials/choix7.php";
            } else if ($choix === 8) {
                require "template/partials/choix8.php";
            } else if ($choix === 9) {
                require "template/partials/choix9.php";
            } else if ($choix === 10) {
                require "template/partials/choix10.php";
            } else if ($choix === 11) {
                require "template/partials/choix11.php";
            } else if ($choix === 12) {
                require "template/partials/choix12.php";
            } else if ($choix === 13) {
                require "template/partials/choix13.php";
            } else if ($choix === 14) {
                require "template/partials/choix14.php";
            } else if ($choix === 15) {
                require "template/partials/choix15.php";
            } else if ($choix === 16) {
                require "template/partials/choix16.php";
            } else if ($choix === 17) {
                require "template/partials/choix17.php";
            } else {
                require "template/partials/choix1.php";
            }
            ?>
        </div>
    </div>
</body>
</html>
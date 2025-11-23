<?php
session_start();

if (isset($_POST["username"])) {
    $_SESSION['username'] = htmlspecialchars($_POST["username"]);
    header("Location: contextualisation.php");
    exit();
}

header("Location: index.html");
exit();
?>
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

$username = $_SESSION['username'];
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
    <title>Contextualisation - Aelys</title>
</head>
<body>
    <div class="container-histoire">
        <div class="cadre-histoire">
            <h1 class="titre-chapitre"><?php echo $username; ?> – L'ÉPOPÉE DES CHEMINS OUBLIÉS</h1>
            
            <p class="texte-histoire">
                Bienvenue dans votre livre virtuel, <?php echo $username; ?> ! 
                Chacun de vos choix marquera un impact sur la finalité de l'histoire. 
                Bon courage !!!
            </p>

            <div class="separation"></div>

            <h2 class="sous-titre">PROLOGUE – LA PORTE DES DESTINS</h2>

            <p class="texte-histoire">
                Elanör était autrefois un royaume de lumière, harmonisé par le <strong>Cœur d'Astréa</strong>, 
                une gemme légendaire dont la magie équilibrée maintenait la vie, les saisons et la paix entre les peuples.
            </p>

            <p class="texte-histoire">
                Mais lorsque la gemme fut brisée en fragments, les forces anciennes se réveillèrent.
                La magie devint instable. Les forêts se mirent à respirer, les pierres commencèrent à chanter, 
                et les ombres à marcher.
            </p>

            <p class="texte-histoire">
                Toi, <strong><?php echo $username; ?></strong>, simple voyageur, traverses la fameuse <strong>Forêt d'Opale</strong>. 
                Une nuit, alors que tu observes les lucioles tournoyer, le ciel s'ouvre soudain en deux. 
                Un éclair de lumière blanche frappe le sol devant toi.
            </p>

            <p class="texte-histoire">
                Quand tes yeux s'habituent, une <strong>porte lumineuse</strong>, faite de symboles flottants, 
                se dresse au milieu du chemin.
            </p>

            <p class="texte-histoire texte-citation">
                « Choisis, <?php echo $username; ?>… Car choisir, c'est exister. Mais tous les chemins n'acceptent pas les vivants. »
            </p>

            <p class="texte-histoire">
                La porte s'ouvre en silence. Derrière, deux sentiers :<br>
                • l'un droit, froid, englouti dans un brouillard mouvant<br>
                • l'autre, à gauche, scintillant d'éclats de pierre colorés
            </p>

            <p class="texte-histoire">
                Ton cœur bat. Tu avances...
            </p>

            <div class="choix-container">
                <a href="histoire.php?choix=1" class="bouton-choix">
                    🚪 Commencer l'aventure
                </a>
            </div>
        </div>
    </div>
</body>
</html>
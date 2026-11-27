<?php
// connexion.php : inclus par tous les fichiers PHP (évite de répéter la connexion)
header("Content-Type: text/html; charset=UTF-8");
mysqli_report(MYSQLI_REPORT_OFF);   // on gère nous-mêmes les erreurs avec "or die"

$cnx = mysqli_connect("localhost", "root", "", "bdcaliforniagym")
    or die("Connexion impossible : " . mysqli_connect_error());
mysqli_set_charset($cnx, "utf8mb4");

// Affiche un message dans une page stylée (style.css) puis arrête le script
function afficher($html) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<title>Résultat</title><link rel="stylesheet" href="style.css"></head>'
       . '<body><div id="result">' . $html . '</div></body></html>';
    exit;
}
?>

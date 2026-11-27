<?php
require "connexion.php";

$cat  = trim($_POST['cat'] ?? '');
$act  = trim($_POST['act'] ?? '');
$prix = $_POST['prix'] ?? '';

if ($cat == '' || $act == '' || !is_numeric($prix) || $prix < 40 || $prix > 500) {
    afficher('<p class="ko">Données invalides.</p>');
}

// 1) La catégorie existe-t-elle ? Sinon on la crée.
$st = mysqli_prepare($cnx, "SELECT idcat FROM categories WHERE nomcat = ?");
mysqli_stmt_bind_param($st, "s", $cat);
mysqli_stmt_execute($st);
mysqli_stmt_bind_result($st, $idcat);
if (!mysqli_stmt_fetch($st)) {
    mysqli_stmt_close($st);
    $st = mysqli_prepare($cnx, "INSERT INTO categories (nomcat) VALUES (?)");
    mysqli_stmt_bind_param($st, "s", $cat);
    mysqli_stmt_execute($st) or die("Problème d'insertion de la catégorie");
    $idcat = mysqli_insert_id($cnx);          // id de la nouvelle catégorie
}
mysqli_stmt_close($st);

// 2) L'activité existe-t-elle déjà dans cette catégorie ?
$st = mysqli_prepare($cnx, "SELECT idact, prix_mens FROM activites WHERE nomact = ? AND idcat = ?");
mysqli_stmt_bind_param($st, "si", $act, $idcat);
mysqli_stmt_execute($st);
mysqli_stmt_bind_result($st, $idact, $ancienPrix);

if (!mysqli_stmt_fetch($st)) {
    // Nouvelle activité -> insertion
    mysqli_stmt_close($st);
    $st = mysqli_prepare($cnx, "INSERT INTO activites (nomact, prix_mens, idcat) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($st, "sdi", $act, $prix, $idcat);
    mysqli_stmt_execute($st) or die("Problème d'insertion de l'activité");
    afficher('<p class="ok">Activité ajoutée avec succès</p>');
}
mysqli_stmt_close($st);

// 3) Activité déjà existante : même prix -> rien à faire, sinon mise à jour du prix
if ((float)$ancienPrix == (float)$prix) {
    afficher('<p class="ko">Cette activité existe déjà avec le même prix.</p>');
}
$st = mysqli_prepare($cnx, "UPDATE activites SET prix_mens = ? WHERE idact = ?");
mysqli_stmt_bind_param($st, "di", $prix, $idact);
mysqli_stmt_execute($st) or die("Problème de mise à jour du prix");
afficher('<p class="ok">Activité existante : le prix a été mis à jour.</p>');
?>

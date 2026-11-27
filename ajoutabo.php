<?php
require "connexion.php";

// 1) Récupération des données du formulaire
$cin = trim($_POST['cin'] ?? '');
$np  = trim($_POST['np']  ?? '');
$g   = $_POST['g']   ?? '';
$dn  = $_POST['dn']  ?? '';
$tel = trim($_POST['tel'] ?? '');

// 2) Contrôle côté serveur (le JavaScript peut être contourné)
if (!preg_match('/^[01][0-9]{7}$/', $cin) || !in_array($g, ['M', 'F']) ||
    $np == '' || $dn == '' || !preg_match('/^[2-57-9][0-9]{7}$/', $tel)) {
    afficher('<p class="ko">Données invalides.</p>');
}

// 3) L'abonné existe-t-il déjà ? (requête préparée : protège contre l'injection SQL)
$st = mysqli_prepare($cnx, "SELECT idabo FROM abonnes WHERE cin = ?");
mysqli_stmt_bind_param($st, "s", $cin);
mysqli_stmt_execute($st);
mysqli_stmt_store_result($st);
if (mysqli_stmt_num_rows($st) > 0) {
    afficher('<p class="ko">Abonné existant !</p>');
}

// 4) Insertion du nouvel abonné (idabo est auto-incrémenté)
$st = mysqli_prepare($cnx, "INSERT INTO abonnes (cin, nomabo, genre, dn, tel) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($st, "sssss", $cin, $np, $g, $dn, $tel);
mysqli_stmt_execute($st) or die("Problème d'insertion : " . mysqli_error($cnx));

// 5) mysqli_insert_id = l'identifiant auto-incrémenté qui vient d'être créé
$id = mysqli_insert_id($cnx);
afficher('<p class="ok">Abonné ajouté avec succès, votre identificateur est : ' . $id . '</p>');
?>

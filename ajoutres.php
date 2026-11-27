<?php
require "connexion.php";

// 1) Données du formulaire
$typeid = $_POST['typeid'] ?? '';
$ident  = trim($_POST['ident'] ?? '');
$dur    = (int)($_POST['dur'] ?? 0);
$hor    = $_POST['hor'] ?? '';
$acts   = $_POST['act'] ?? [];

// 2) Contrôle côté serveur
if (!in_array($typeid, ['cin', 'idabo']) || $ident == '' || !in_array($dur, [1, 6, 12]) ||
    !in_array($hor, ['Matin', 'Apres-Midi', 'Soir']) || !is_array($acts) || count($acts) < 1 || count($acts) > 5) {
    afficher('<p class="ko">Données invalides.</p>');
}

// 3) Recherche de l'abonné par CIN ou par identifiant
if ($typeid == 'cin') {
    $st = mysqli_prepare($cnx, "SELECT idabo FROM abonnes WHERE cin = ?");
    mysqli_stmt_bind_param($st, "s", $ident);
} else {
    $st = mysqli_prepare($cnx, "SELECT idabo FROM abonnes WHERE idabo = ?");
    $idnum = (int)$ident;
    mysqli_stmt_bind_param($st, "i", $idnum);
}
mysqli_stmt_execute($st);
mysqli_stmt_bind_result($st, $idabo);
if (!mysqli_stmt_fetch($st)) {
    afficher('<p class="ko">Abonné inexistant !</p>');
}
mysqli_stmt_close($st);

// 4) Mois réellement payés : 6 mois -> 1 mois gratuit ; 1 an -> 2 mois gratuits
if ($dur == 6)       $moisPayes = 5;
elseif ($dur == 12)  $moisPayes = 10;
else                 $moisPayes = 1;

// 5) Une réservation par activité cochée
$total = 0;       // prix total à payer
$nbOk  = 0;       // réservations effectuées
$deja  = [];      // activités déjà réservées et encore valables

foreach ($acts as $a) {
    $idact = (int)$a;

    // prix mensuel de l'activité
    $st = mysqli_prepare($cnx, "SELECT nomact, prix_mens FROM activites WHERE idact = ?");
    mysqli_stmt_bind_param($st, "i", $idact);
    mysqli_stmt_execute($st);
    mysqli_stmt_bind_result($st, $nomact, $prix);
    if (!mysqli_stmt_fetch($st)) { mysqli_stmt_close($st); continue; }   // activité inconnue : on ignore
    mysqli_stmt_close($st);

    // déjà une réservation valable pour cette activité ?
    $st = mysqli_prepare($cnx, "SELECT 1 FROM reservation WHERE idabo = ? AND idact = ? AND datefin >= CURDATE()");
    mysqli_stmt_bind_param($st, "ii", $idabo, $idact);
    mysqli_stmt_execute($st);
    mysqli_stmt_store_result($st);
    if (mysqli_stmt_num_rows($st) > 0) { $deja[] = $nomact; mysqli_stmt_close($st); continue; }
    mysqli_stmt_close($st);

    // insertion : date de début = aujourd'hui ; date de fin = aujourd'hui + durée
    $st = mysqli_prepare($cnx, "INSERT INTO reservation (idabo, idact, horaire, dateres, datefin)
                                VALUES (?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? MONTH))");
    mysqli_stmt_bind_param($st, "iisi", $idabo, $idact, $hor, $dur);
    mysqli_stmt_execute($st) or die("Problème d'insertion : " . mysqli_error($cnx));
    mysqli_stmt_close($st);

    $total += $prix * $moisPayes;
    $nbOk++;
}

// 6) Messages
$msg = '';
if ($nbOk > 0) {
    $msg .= '<p class="ok">Réservation effectuée avec succès</p>';
    $msg .= '<p>Prix à payer : <b>' . number_format($total, 3, '.', ' ') . ' DT</b> '
          . '(' . $moisPayes . ' mois payé' . ($moisPayes > 1 ? 's' : '') . ' sur ' . $dur . ')</p>';
}
if (count($deja) > 0) {
    $msg .= '<p class="ko">Déjà réservée(s) : ' . htmlspecialchars(implode(', ', $deja)) . '</p>';
}
if ($msg == '') $msg = '<p class="ko">Aucune réservation effectuée.</p>';
afficher($msg);
?>

<?php
require "connexion.php";

// 1) Horaires demandés (liste blanche : on n'accepte que ces 3 valeurs)
$tous = ['Matin', 'Apres-Midi', 'Soir'];
if (isset($_POST['tj'])) {
    $horaires = $tous;                                            // toute la journée
} else {
    $horaires = array_values(array_intersect($tous, $_POST['hor'] ?? []));
}
if (count($horaires) == 0) afficher('<p class="ko">Veuillez choisir au moins un horaire.</p>');

// 2) Activité demandée : toutes ou une seule
$filtreAct = "";
if (($_POST['cact'] ?? 'ta') == 'sp') {
    $filtreAct = " AND a.idact = " . (int)($_POST['act'] ?? 0);   // (int) = valeur sûre
}
$listeHor = "'" . implode("','", $horaires) . "'";                // valeurs issues de la liste blanche

// 3) Réservations valables AUJOURD'HUI : dateres <= aujourd'hui <= datefin
$req = "SELECT a.nomact, r.horaire, ab.nomabo, ab.genre, ab.tel
        FROM reservation r
        JOIN abonnes   ab ON ab.idabo = r.idabo
        JOIN activites a  ON a.idact  = r.idact
        WHERE CURDATE() BETWEEN r.dateres AND r.datefin
          AND r.horaire IN ($listeHor) $filtreAct
        ORDER BY a.nomact, FIELD(r.horaire, 'Matin', 'Apres-Midi', 'Soir'), ab.nomabo";
$res = mysqli_query($cnx, $req) or die("Problème de requête : " . mysqli_error($cnx));

if (mysqli_num_rows($res) == 0) {
    afficher('<p class="ko">Aucune réservation trouvée pour aujourd’hui !</p>');
}

// 4) Affichage : Activité > Horaire > liste numérotée des abonnés
$libelle = ['Matin' => 'Matin', 'Apres-Midi' => 'Après-midi', 'Soir' => 'Soir'];
$html = '';
$actCourante = ""; $horCourant = ""; $n = 0;
while ($t = mysqli_fetch_assoc($res)) {
    if ($t['nomact'] != $actCourante) {                 // nouvelle activité
        $actCourante = $t['nomact']; $horCourant = "";
        $html .= '<div class="aff1"><b>' . htmlspecialchars($actCourante) . '</b></div>';
    }
    if ($t['horaire'] != $horCourant) {                 // nouvel horaire : on repart à 1
        $horCourant = $t['horaire']; $n = 0;
        $html .= '<div class="aff2">' . $libelle[$horCourant] . '</div>';
    }
    $n++;
    $html .= '<div class="aff3">' . $n . '- ' . htmlspecialchars($t['nomabo'])
           . ' (' . $t['genre'] . ') ' . $t['tel'] . '</div>';
}
afficher($html);
?>

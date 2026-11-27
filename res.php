<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations</title>
    <link rel="stylesheet" href="style.css">
    <script src="controles.js"></script>
</head>
<body>
    <form id="myForm" action="ajoutres.php" method="post" onsubmit="return verifres()" novalidate>

        <fieldset class="zone-groupe">
            <legend class="legende">Identification</legend>
            <input type="radio" name="typeid" id="cin" value="cin"><label for="cin" class="r">CIN</label>
            <input type="radio" name="typeid" id="idabo" value="idabo"><label for="idabo" class="r">ID Abonné</label>
            <br>
            <input type="text" id="ident" name="ident">
        </fieldset>

        <label for="dur">Durée :</label>
        <select name="dur" id="dur">
            <option value="0">Choisir durée</option>
            <option value="1">1 mois</option>
            <option value="6">6 mois</option>
            <option value="12">1 an</option>
        </select><br>

        <label for="hor">Horaire :</label>
        <select name="hor" id="hor">
            <option value="0">Choisir horaire</option>
            <option value="Matin">Matin</option>
            <option value="Apres-Midi">Après-midi</option>
            <option value="Soir">Soir</option>
        </select><br>

        <label>Choisir activité (1 à 5) :</label>
        <?php
        require "connexion.php";
        // Jointure : on récupère chaque activité avec le nom de sa catégorie
        $req = "SELECT c.idcat, c.nomcat, a.idact, a.nomact
                FROM categories c, activites a
                WHERE a.idcat = c.idcat
                ORDER BY c.nomcat, a.nomact";
        $res = mysqli_query($cnx, $req) or die("Problème de requête : " . mysqli_error($cnx));

        $catCourante = "";   // catégorie en cours d'affichage
        $i = 1;              // compteur pour fabriquer des id uniques (c1, c2, ...)
        while ($t = mysqli_fetch_array($res)) {
            // Quand la catégorie change : on ferme le groupe précédent et on ouvre le suivant
            if ($catCourante != $t['nomcat']) {
                if ($catCourante != "") echo "</fieldset>";
                echo '<fieldset class="zone-groupe"><legend class="legende">' . htmlspecialchars($t['nomcat']) . '</legend>';
                $catCourante = $t['nomcat'];
            }
            echo '<input type="checkbox" id="c' . $i . '" name="act[]" value="' . $t['idact'] . '" class="x">';
            echo '<label for="c' . $i . '">' . htmlspecialchars($t['nomact']) . '</label>';
            $i++;
        }
        if ($catCourante != "") echo "</fieldset>";   // fermer le dernier groupe
        ?>
        <br>
        <div id="bt"><input type="submit" value="Valider"><input type="reset" value="Annuler"></div>
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planning</title>
    <link rel="stylesheet" href="style.css">
    <script src="controles.js"></script>
</head>
<body>
    <form action="affplan.php" method="post" onsubmit="return verifplan()"
          onreset="setTimeout(function(){ gererHoraires(); gererActivite(); }, 0)" novalidate>
        <fieldset>
            <legend>Horaire :</legend>
            <!-- coché par défaut ; les 3 autres sont désactivées par défaut -->
            <input type="checkbox" name="tj" id="tj" value="tj" checked onchange="gererHoraires()">
            <label for="tj" class="r">Toute la journée</label>
            <input type="checkbox" name="hor[]" id="m"  value="Matin"      disabled>
            <label for="m" class="r">Matin</label>
            <input type="checkbox" name="hor[]" id="am" value="Apres-Midi" disabled>
            <label for="am" class="r">Après-midi</label>
            <input type="checkbox" name="hor[]" id="s"  value="Soir"       disabled>
            <label for="s" class="r">Soir</label>
        </fieldset>

        <fieldset>
            <legend>Activité :</legend>
            <input type="radio" name="cact" id="ta" value="ta" checked onchange="gererActivite()">
            <label for="ta" class="r">Toutes les activités</label>
            <input type="radio" name="cact" id="sp" value="sp" onchange="gererActivite()">
            <label for="sp" class="r">Activité spécifique</label>
            <br>
            <select id="act" name="act" disabled>
                <option value="0">Choisir activité</option>
                <?php
                require "connexion.php";
                $res = mysqli_query($cnx, "SELECT idact, nomact FROM activites ORDER BY nomact")
                    or die("Problème de requête : " . mysqli_error($cnx));
                while ($t = mysqli_fetch_array($res)) {
                    echo '<option value="' . $t['idact'] . '">' . htmlspecialchars($t['nomact']) . '</option>';
                }
                ?>
            </select>
        </fieldset>
        <br>
        <div id="bt"><input type="submit" value="Valider"><input type="reset" value="Annuler"></div>
    </form>
</body>
</html>

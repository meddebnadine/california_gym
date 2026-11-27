<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités</title>
    <link rel="stylesheet" href="style.css">
    <script src="controles.js"></script>
</head>
<body>
    <?php
    require "connexion.php";
    $res = mysqli_query($cnx, "SELECT nomcat FROM categories ORDER BY nomcat")
        or die("Problème de requête : " . mysqli_error($cnx));
    ?>
    <form action="ajoutact.php" method="post" onsubmit="return verifAct()" novalidate>
        <label for="cat">Catégorie :</label>
        <!-- list="x" relie le champ à la <datalist> : suggestions pendant la saisie -->
        <input type="text" id="cat" name="cat" list="x" maxlength="30" autocomplete="off">
        <datalist id="x">
            <?php
            while ($t = mysqli_fetch_array($res)) {
                echo '<option value="' . htmlspecialchars($t['nomcat']) . '">';
            }
            ?>
        </datalist>

        <label for="act">Nom de l'activité :</label>
        <input type="text" id="act" name="act" maxlength="30">

        <label for="prix">Prix mensuel (DT) :</label>
        <input type="number" id="prix" name="prix" step="0.001" min="40" max="500">

        <br>
        <div id="bt"><input type="submit" value="Valider"><input type="reset" value="Annuler"></div>
    </form>
</body>
</html>

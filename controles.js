/* ============================================================
   controles.js : toutes les fonctions JavaScript du site
   California Gym
   ============================================================ */


/* ------------------------------------------------------------
   1) FONCTIONS UTILITAIRES (réutilisées partout)
   ------------------------------------------------------------ */

// Vrai si la chaîne est non vide et ne contient QUE des chiffres.
// (isNaN() seul est dangereux : "1e000000" ou "12 345" passeraient)
function estChiffres(ch) {
    if (ch == "") return false
    for (var i = 0; i < ch.length; i++) {
        if (ch[i] < "0" || ch[i] > "9") return false
    }
    return true
}

// Vrai si la chaîne ne contient que des lettres (accents compris) et des espaces
function alpha(ch) {
    ch = ch.toUpperCase()
    for (var i = 0; i < ch.length; i++) {
        var c = ch[i]
        var estLettre = (c >= "A" && c <= "Z") || ch.charCodeAt(i) >= 192
        if (!estLettre && c != " ") return false
    }
    return true
}

// Affiche une erreur : bordure rouge + message sous le champ. Retourne false.
function erreur(idChamp, idErr, message) {
    document.getElementById(idChamp).style.borderColor = "red"
    if (idErr) document.getElementById(idErr).innerHTML = message
    return false
}

// Retour à l'apparence normale du champ (le CSS reprend la main). Retourne true.
function ok(idChamp, idErr) {
    document.getElementById(idChamp).style.borderColor = ""
    if (idErr) document.getElementById(idErr).innerHTML = ""
    return true
}

// Un CIN valide : 8 chiffres, commence par 0 ou 1
function cinValide(cin) {
    return cin.length == 8 && estChiffres(cin) && (cin[0] == "0" || cin[0] == "1")
}


/* ------------------------------------------------------------
   2) index.html : IMC et poids idéal
   ------------------------------------------------------------ */

function affrange() {
    document.getElementById("tr").value = document.getElementById("taille").value
}

function calcul() {
    var tailleCm = Number(document.getElementById("taille").value)
    var poids = document.getElementById("p").value
    var age = document.getElementById("age").value
    var H = document.getElementById("h")
    var F = document.getElementById("f")

    // --- Contrôles de saisie ---
    if (age == "" || isNaN(age) || Number(age) <= 0 || Number(age) > 120) {
        alert("Veuillez vérifier votre âge")
        return false
    }
    if (poids == "" || isNaN(poids) || Number(poids) <= 0) {
        alert("Veuillez vérifier votre poids")
        return false
    }
    if (!H.checked && !F.checked) {
        alert("Veuillez cocher votre sexe")
        return false
    }
    age = Number(age)
    poids = Number(poids)

    // --- IMC = poids / taille² (taille en mètres) ---
    var tailleM = tailleCm / 100
    var imc = Math.round(poids / (tailleM * tailleM) * 100) / 100

    // --- Poids idéal : formule de Lorentz modifiée ---
    var pd
    if (H.checked) {
        pd = (tailleCm - 100) - ((tailleCm - 150) / 4) + (age / 10 * 0.7)
    } else {
        pd = (tailleCm - 100) - ((tailleCm - 150) / 2) + (age / 10 * 0.6)
    }

    // --- Interprétation (conditions en cascade : on teste du plus petit au plus grand) ---
    var texte, couleur
    if (imc < 16.5) {
        texte = "Anorexie ou dénutrition"; couleur = "blue"
    } else if (imc < 18.5) {
        texte = "Insuffisance pondérale ou maigreur"; couleur = "blue"
    } else if (imc < 25) {
        texte = "Poids normal"; couleur = "green"
    } else if (imc < 30) {
        texte = "Surpoids"; couleur = "orange"
    } else if (imc < 35) {
        texte = "Obésité modérée"; couleur = "red"
    } else if (imc < 40) {
        texte = "Obésité sévère"; couleur = "red"
    } else {
        texte = "Obésité morbide ou massive"; couleur = "red"
    }

    // --- Affichage sous le bouton Calculer ---
    document.getElementById("imc").value = "Votre IMC est : " + imc
    document.getElementById("etat").value = texte
    document.getElementById("pd").value = "Votre poids idéal est : " + pd.toFixed(1) + " kg"
    document.getElementById("imc").style.color = couleur
    document.getElementById("etat").style.color = couleur
    document.getElementById("pd").style.color = couleur
}


/* ------------------------------------------------------------
   3) abo.html : ajout d'un abonné
   Chaque fonction retourne true (champ valide) ou false (erreur)
   ------------------------------------------------------------ */

function verifcin() {
    var cin = document.getElementById("cin").value
    if (!cinValide(cin)) {
        return erreur("cin", "errcin", "Le CIN doit contenir 8 chiffres et commencer par 0 ou 1")
    }
    return ok("cin", "errcin")
}

function verifnp() {
    var np = document.getElementById("np").value
    if (np.length < 8 || np.length > 50 ||
        np.indexOf(" ") == -1 || np[0] == " " || np[np.length - 1] == " " ||
        !alpha(np)) {
        return erreur("np", "errnp", "Nom et prénom : 8 à 50 lettres avec au moins un espace (ni au début ni à la fin)")
    }
    return ok("np", "errnp")
}

function verifgenre() {
    var g = document.getElementsByName("g")
    if (!g[0].checked && !g[1].checked) {
        document.getElementById("errg").innerHTML = "Veuillez choisir le genre"
        return false
    }
    document.getElementById("errg").innerHTML = ""
    return true
}

function verifage() {
    var v = document.getElementById("dn").value        // format AAAA-MM-JJ
    if (v == "") {
        return erreur("dn", "errdn", "Veuillez saisir la date de naissance")
    }
    var p = v.split("-")
    var an = Number(p[0]), mois = Number(p[1]), jour = Number(p[2])
    var auj = new Date()
    var age = auj.getFullYear() - an
    // l'anniversaire de cette année n'est pas encore passé -> un an de moins
    if (auj.getMonth() + 1 < mois || (auj.getMonth() + 1 == mois && auj.getDate() < jour)) {
        age--
    }
    if (age < 6 || age > 80) {
        return erreur("dn", "errdn", "L'âge doit être compris entre 6 et 80 ans")
    }
    return ok("dn", "errdn")
}

function veriftel() {
    var tel = document.getElementById("tel").value
    // 8 chiffres, premier chiffre différent de 0, 1, 6 et 8
    if (tel.length != 8 || !estChiffres(tel) || "0168".indexOf(tel[0]) != -1) {
        return erreur("tel", "errtel", "Le numéro doit contenir 8 chiffres et ne pas commencer par 0, 1, 6 ou 8")
    }
    return ok("tel", "errtel")
}

// Appelée au clic sur « Valider » : on lance TOUS les contrôles
// (pour afficher toutes les erreurs d'un coup) puis on bloque l'envoi si besoin.
function verifabo() {
    var a = verifcin()
    var b = verifnp()
    var c = verifgenre()
    var d = verifage()
    var e = veriftel()
    return a && b && c && d && e
}


/* ------------------------------------------------------------
   4) act.php : ajout d'une activité
   Règle de l'énoncé : en cas d'erreur -> on vide le champ,
   on place le curseur dedans et la bordure devient rouge.
   ------------------------------------------------------------ */

function champInvalide(id) {
    var champ = document.getElementById(id)
    champ.value = ""
    champ.style.borderColor = "red"
    champ.focus()
    return false
}

// Prix : entier OU réel avec exactement 3 chiffres après le point, entre 40 et 500
function prixValide(p) {
    if (p == "") return false
    var pos = p.indexOf(".")
    if (pos == -1) {
        if (!estChiffres(p)) return false
    } else {
        var entier = p.substring(0, pos)
        var decimales = p.substring(pos + 1)
        if (!estChiffres(entier) || !estChiffres(decimales) || decimales.length != 3) return false
    }
    return Number(p) >= 40 && Number(p) <= 500
}

function verifAct() {
    var cat = document.getElementById("cat").value.trim()
    var act = document.getElementById("act").value.trim()
    var prix = document.getElementById("prix").value

    if (cat == "" || cat.length > 30 || !alpha(cat)) {
        alert("Catégorie : 30 caractères maximum, lettres et espaces uniquement")
        return champInvalide("cat")
    }
    document.getElementById("cat").style.borderColor = ""

    if (act == "" || act.length > 30 || !alpha(act)) {
        alert("Nom de l'activité : 30 caractères maximum, lettres et espaces uniquement")
        return champInvalide("act")
    }
    document.getElementById("act").style.borderColor = ""

    if (!prixValide(prix)) {
        alert("Prix : un nombre entre 40 et 500 (entier ou avec 3 chiffres après le point)")
        return champInvalide("prix")
    }
    document.getElementById("prix").style.borderColor = ""
    return true
}


/* ------------------------------------------------------------
   5) res.php : ajout d'une réservation
   ------------------------------------------------------------ */

function verifres() {
    var typeId = document.getElementsByName("typeid")
    var ident = document.getElementById("ident").value
    var nb = 0

    // --- Identification : une option obligatoire + valeur cohérente ---
    if (!typeId[0].checked && !typeId[1].checked) {
        alert("Veuillez choisir le mode d'identification (CIN ou ID abonné)")
        return false
    }
    if (typeId[0].checked) {                       // option CIN
        if (!cinValide(ident)) {
            alert("CIN invalide : 8 chiffres commençant par 0 ou 1")
            return champInvalide("ident")
        }
    } else {                                       // option ID abonné
        if (!estChiffres(ident) || ident.length > 11) {
            alert("ID abonné invalide : 11 chiffres au maximum")
            return champInvalide("ident")
        }
    }
    document.getElementById("ident").style.borderColor = ""

    // --- Durée et horaire : sélection obligatoire ---
    if (document.getElementById("dur").value == "0") {
        alert("Veuillez choisir la durée")
        return false
    }
    if (document.getElementById("hor").value == "0") {
        alert("Veuillez choisir l'horaire")
        return false
    }

    // --- Activités : entre 1 et 5 cases cochées ---
    var act = document.getElementsByName("act[]")
    for (var i = 0; i < act.length; i++) {
        if (act[i].checked) nb++
    }
    if (nb < 1 || nb > 5) {
        alert("Veuillez choisir entre 1 et 5 activités")
        return false
    }
    return true
}


/* ------------------------------------------------------------
   6) plan.php : planning du jour
   ------------------------------------------------------------ */

// « Toute la journée » cochée -> les 3 autres cases sont désactivées (et décochées)
function gererHoraires() {
    var tj = document.getElementById("tj").checked
    var ids = ["m", "am", "s"]
    for (var i = 0; i < ids.length; i++) {
        var c = document.getElementById(ids[i])
        c.disabled = tj
        if (tj) c.checked = false
    }
}

// « Activité spécifique » -> la liste est activée ; sinon désactivée
function gererActivite() {
    var specifique = document.getElementById("sp").checked
    var liste = document.getElementById("act")
    liste.disabled = !specifique
    if (!specifique) liste.value = "0"
}

function verifplan() {
    var tj = document.getElementById("tj").checked
    if (!tj &&
        !document.getElementById("m").checked &&
        !document.getElementById("am").checked &&
        !document.getElementById("s").checked) {
        alert("Veuillez cocher au moins un horaire")
        return false
    }
    if (document.getElementById("sp").checked && document.getElementById("act").value == "0") {
        alert("Veuillez choisir une activité dans la liste")
        return false
    }
    return true
}

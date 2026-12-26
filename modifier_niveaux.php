
<?php
require_once "verifier_admin.php";
require_once "config.php";

// Récupérer l'identifiant du niveau
$id = $_GET["id"] ?? null;

if (!$id) {
    die("Identifiant du niveau manquant.");
}

// Récupérer les informations du niveau
$requete = $connexion->prepare(
    "SELECT * FROM niveaux WHERE id = ?"
);
$requete->execute([$id]);

$niveau = $requete->fetch(PDO::FETCH_ASSOC);

if (!$niveau) {
    die("Niveau introuvable.");
}

// Modifier le niveau
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom_niveau = trim($_POST["nom_niveau"]);

    if ($nom_niveau !== "") {

        $sql = "UPDATE niveaux
                SET nom_niveau = ?
                WHERE id = ?";

        $requete = $connexion->prepare($sql);
        $requete->execute([$nom_niveau, $id]);

        header("Location: niveau.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un niveau</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Modifier un niveau</h1>

<form method="POST" class="form-filiere">

    <label>Nom du niveau :</label>

    <input type="text"
           name="nom_niveau"
           value="<?= htmlspecialchars($niveau['nom_niveau']) ?>"
           required>

    <button type="submit">
        Enregistrer les modifications
    </button>

</form>

</body>
</html>

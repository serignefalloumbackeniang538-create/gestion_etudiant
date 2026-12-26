
<?php
require_once "verifier_admin.php";
require_once "config.php";

// Récupérer l'identifiant de la filière
$id = $_GET["id"] ?? null;

if (!$id) {
    die("Identifiant de filière manquant.");
}

// Récupérer les informations de la filière
$requete = $connexion->prepare(
    "SELECT * FROM filieres WHERE id = ?"
);

$requete->execute([$id]);

$filiere = $requete->fetch(PDO::FETCH_ASSOC);

if (!$filiere) {
    die("Filière introuvable.");
}

// Modifier la filière
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom_filiere = trim($_POST["nom_filiere"]);

    if ($nom_filiere !== "") {

        $sql = "UPDATE filieres
                SET nom_filiere = ?
                WHERE id = ?";

        $requete = $connexion->prepare($sql);

        $requete->execute([$nom_filiere, $id]);

        header("Location: filiere.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une filière</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Modifier une filière</h1>

    <form method="POST" class="form-filiere">

        <label>Nom de la filière :</label>

        <input
            type="text"
            name="nom_filiere"
            value="<?= htmlspecialchars($filiere['nom_filiere']) ?>"
            required
        >

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

</body>
</html>

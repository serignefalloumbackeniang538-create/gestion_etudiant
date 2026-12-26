
<?php
require_once "config.php";


// Ajouter un nouveau niveau
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter"])) {

    $nom_niveau = trim($_POST["nom_niveau"]);

    if ($nom_niveau !== "") {
        $sql = "INSERT INTO niveaux (nom_niveau)
                VALUES (:nom_niveau)";

        $requete = $connexion->prepare($sql);
        $requete->execute(["nom_niveau" => $nom_niveau]);

        header("Location: niveau.php");
        exit;
    }
}


// Récupérer tous les niveaux
$requete = $connexion->query(
    "SELECT * FROM niveaux ORDER BY id ASC"
);

$niveaux = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des niveaux</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Étudiants</a>
    <a href="filiere.php">Filières</a>
    <a href="niveaux.php">Niveaux</a>
</nav>


<h2>Ajouter un niveau</h2>

<form method="POST" action="" class="form-filiere">

    <label>Nom du niveau :</label>

    <input type="text" name="nom_niveau"
           placeholder="Exemple : L4" required>

    <button type="submit" name="ajouter">
        Ajouter le niveau
    </button>

</form>


<table>
 <tr>
    <th>ID</th>
    <th>Nom du niveau</th>
    <th>Actions</th>
</tr>

    
<?php foreach ($niveaux as $niveau) { ?>
    <tr>
        <td><?= htmlspecialchars($niveau['id']) ?></td>

        <td><?= htmlspecialchars($niveau['nom_niveau']) ?></td>

       
<td>
    <a href="modifier_niveaux.php?id=<?= $niveau['id'] ?>">
        Modifier
    </a>

    <a href="supprimer_niveaux.php?id=<?= $niveau['id'] ?>"
       onclick="return confirm('Voulez-vous vraiment supprimer ce niveau ?')">
        Supprimer
    </a>
</td>

    </tr>
<?php } ?>


</table>

</body>
</html>

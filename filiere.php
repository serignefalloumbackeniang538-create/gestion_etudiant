
<?php
require_once "verifier_admin.php";
require_once "config.php";

// Ajouter une nouvelle filière
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter"])) {

    $nom_filiere = trim($_POST["nom_filiere"]);

    if ($nom_filiere !== "") {

        $sql = "INSERT INTO filieres (nom_filiere)
                VALUES (:nom_filiere)";

        $requete = $connexion->prepare($sql);

        $requete->execute([
            "nom_filiere" => $nom_filiere
        ]);

        header("Location: filiere.php");
        exit;
    }
}

// Récupérer toutes les filières
$requete = $connexion->query(
    "SELECT * FROM filieres ORDER BY id ASC"
);

$filieres = $requete->fetchAll(PDO::FETCH_ASSOC);
?>


<h2>Ajouter une filière</h2>

<form method="POST" action="" class="form-filiere">
    
    <label>Nom de la filière :</label>

    <input
        type="text"
        name="nom_filiere"
        placeholder="Exemple : Informatique"
        required
    >

    <button type="submit" name="ajouter">
        Ajouter la filière
    </button>

</form>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des filières</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="index.php">Étudiants</a>
    <a href="filiere.php">Filières</a>
    <a href="niveaux.php">Niveaux</a>
</nav>

    <h2>Liste des filières</h2>

    <table>
        <tr>
           
    <th>ID</th>
    <th>Nom de la filière</th>
    <th>Actions</th>

        </tr>

        <?php foreach ($filieres as $filiere) { ?>
        <tr>
    <td><?= htmlspecialchars($filiere['id']) ?></td>

    <td><?= htmlspecialchars($filiere['nom_filiere']) ?></td>

    <td>
        <a href="modifier_filiere.php?id=<?= $filiere['id'] ?>">
            Modifier
        </a>
         <a href="supprimer_filiere.php?id=<?= $filiere['id'] ?>"
   onclick="return confirm('Voulez-vous vraiment supprimer cette filière ?')">
    Supprimer
          </a>
    </td>
    
</tr>
        <?php } ?>

    </table>

</body>
</html>
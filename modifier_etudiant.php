<?php
require_once "verifier_admin.php";
require_once "config.php";

// Récupérer l'identifiant de l'étudiant
$id = $_GET["id"];

// Rechercher l'étudiant dans la base de données
$sql = "SELECT * FROM etudiants WHERE id = ?";
$requete = $connexion->prepare($sql);
$requete->execute([$id]);

$etudiant = $requete->fetch(PDO::FETCH_ASSOC);

// Vérifier si l'étudiant existe
if (!$etudiant) {
    die("Étudiant introuvable.");
}
// Modifier les informations après validation du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "UPDATE etudiants SET
        matricule = ?,
        nom = ?,
        prenom = ?,
        date_naissance = ?,
        email = ?
        WHERE id = ?";

    $requete = $connexion->prepare($sql);

    $requete->execute([
        $_POST["matricule"],
        $_POST["nom"],
        $_POST["prenom"],
        $_POST["date_naissance"],
        $_POST["email"],
        $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Modifier un étudiant</h1>

<form method="POST">

    <label>Matricule :</label>
    <input type="text" name="matricule"
           value="<?= htmlspecialchars($etudiant['matricule']) ?>" required>

    <label>Nom :</label>
    <input type="text" name="nom"
           value="<?= htmlspecialchars($etudiant['nom']) ?>" required>

    <label>Prénom :</label>
    <input type="text" name="prenom"
           value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>

    <label>Date de naissance :</label>
    <input type="date" name="date_naissance"
           value="<?= htmlspecialchars($etudiant['date_naissance']) ?>" required>

    <label>Email :</label>
    <input type="email" name="email"
           value="<?= htmlspecialchars($etudiant['email']) ?>" required>

    <button type="submit">Enregistrer les modifications</button>

</form>

</body>
</html>
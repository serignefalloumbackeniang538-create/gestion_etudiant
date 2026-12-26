
<?php
session_start();
require_once "config.php";

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom_utilisateur = trim($_POST["nom_utilisateur"]);
    $mot_de_passe = $_POST["mot_de_passe"];

    $sql = "SELECT * FROM administrateurs
            WHERE nom_utilisateur = ?";

    $requete = $connexion->prepare($sql);
    $requete->execute([$nom_utilisateur]);

    $admin = $requete->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($mot_de_passe, $admin["mot_de_passe"])) {

        $_SESSION["admin"] = $admin["nom_utilisateur"];

        header("Location: admin.php");
        exit;

    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion administrateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Connexion administrateur</h1>

<p style="color:red; text-align:center;">
    <?= htmlspecialchars($erreur) ?>
</p>

<form method="POST">

    <label>Nom d'utilisateur :</label>
    <input type="text" name="nom_utilisateur" required>

    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required>

    <button type="submit">Se connecter</button>

</form>

</body>
</html>

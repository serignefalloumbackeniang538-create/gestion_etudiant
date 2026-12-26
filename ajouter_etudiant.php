<?php
require_once "config.php";

// Récupérer les filières
$filieres = $connexion->query(
    "SELECT * FROM filieres"
)->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les niveaux
$niveaux = $connexion->query(
    "SELECT * FROM niveaux"
)->fetchAll(PDO::FETCH_ASSOC);

// Enregistrer l'étudiant
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  
    // Générer automatiquement le matricule
    $annee = date("Y");
    $prefixe = "ETU" . $annee;

    $requeteNumero = $connexion->prepare(
        "SELECT MAX(CAST(SUBSTRING(matricule, 8) AS UNSIGNED))
         FROM etudiants
         WHERE matricule LIKE ?"
    );

    $requeteNumero->execute([$prefixe . "%"]);

    $dernierNumero = $requeteNumero->fetchColumn();

    $nouveauNumero = (int)$dernierNumero + 1;

    $matricule = $prefixe . str_pad($nouveauNumero, 3, "0", STR_PAD_LEFT);


    $sql = "INSERT INTO etudiants
    (matricule, nom, prenom, date_naissance, email, filiere_id, niveau_id)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $requete = $connexion->prepare($sql);

    $requete->execute([
        $matricule,
        $_POST["nom"],
        $_POST["prenom"],
        $_POST["date_naissance"],
        $_POST["email"],
        $_POST["filiere_id"],
        $_POST["niveau_id"]
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Ajouter un étudiant</h1>

<form method="POST">

    <label>Nom :</label>
    <input type="text" name="nom" required>

    <label>Prénom :</label>
    <input type="text" name="prenom" required>

    <label>Date de naissance :</label>
    <input type="date" name="date_naissance" required>

    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Filière :</label>
    <select name="filiere_id" required>
        <option value="">Choisir une filière</option>

        <?php foreach ($filieres as $filiere) { ?>
            <option value="<?= $filiere['id'] ?>">
                <?= htmlspecialchars($filiere['nom_filiere']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Niveau :</label>
    <select name="niveau_id" required>
        <option value="">Choisir un niveau</option>

        <?php foreach ($niveaux as $niveau) { ?>
            <option value="<?= $niveau['id'] ?>">
                <?= htmlspecialchars($niveau['nom_niveau']) ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Enregistrer l'étudiant</button>

</form>

</body>
</html>
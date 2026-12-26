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
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

// Récupérer les données du formulaire
$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$date_naissance = $_POST["date_naissance"] ?? "";
$email = trim($_POST["email"] ?? "");
$filiere_id = $_POST["filiere_id"] ?? "";
$niveau_id = $_POST["niveau_id"] ?? "";

// Vérifier les champs obligatoires
if (
    empty($nom) || empty($prenom) ||
    empty($date_naissance) || empty($email) ||
    empty($filiere_id) || empty($niveau_id)
) {
    $erreur = "Veuillez remplir tous les champs.";
}

// Vérifier le format de l'adresse e-mail
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreur = "Veuillez saisir une adresse e-mail valide.";
}
// Vérifier la date de naissance
elseif (
    !DateTime::createFromFormat('Y-m-d', $date_naissance) ||
    DateTime::createFromFormat('Y-m-d', $date_naissance)->format('Y-m-d') !== $date_naissance ||
    $date_naissance > date("Y-m-d")
) {
    $erreur = "Veuillez saisir une date de naissance valide.";
}

// Vérifier si l'adresse e-mail existe déjà
else {
    $verification = $connexion->prepare(
        "SELECT id FROM etudiants WHERE email = ?"
    );

    $verification->execute([$email]);

    if ($verification->fetch()) {
        $erreur = "Cette adresse e-mail est déjà utilisée.";
    }
}

if ($erreur === "") {
  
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
    $nom,
    $prenom,
    $date_naissance,
    $email,
    $filiere_id,
    $niveau_id
]);

    header("Location: inscription.php?success=1");
    exit;
}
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

<h1>Formulaire d'inscription des étudiants</h1>

<?php if ($erreur !== "") { ?>

    <p style="color: red; text-align: center;">
        <?= htmlspecialchars($erreur) ?>
    </p>

<?php } elseif (isset($_GET["success"])) { ?>

    <p style="color: green; text-align: center;">
        Votre inscription a été enregistrée avec succès !
    </p>

<?php } ?>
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
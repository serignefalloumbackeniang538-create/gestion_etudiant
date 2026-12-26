
<?php
session_start();

// Vérifier si l'administrateur est connecté
if (!isset($_SESSION["admin"])) {
    header("Location: connexion_admin.php");
    exit;
}

require_once "config.php";

// Récupérer les étudiants
$sql = "SELECT etudiants.*,
               filieres.nom_filiere,
               niveaux.nom_niveau
        FROM etudiants
        INNER JOIN filieres
        ON etudiants.filiere_id = filieres.id
        INNER JOIN niveaux
        ON etudiants.niveau_id = niveaux.id
        ORDER BY etudiants.id DESC";

$requete = $connexion->query($sql);
$etudiants = $requete->fetchAll(PDO::FETCH_ASSOC);
// Compter les étudiants
$total_etudiants = $connexion->query(
    "SELECT COUNT(*) FROM etudiants"
)->fetchColumn();

// Compter les filières
$total_filieres = $connexion->query(
    "SELECT COUNT(*) FROM filieres"
)->fetchColumn();

// Compter les niveaux
$total_niveaux = $connexion->query(
    "SELECT COUNT(*) FROM niveaux"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Espace administrateur</h1>

<p style="text-align:center;">
    Bienvenue <?= htmlspecialchars($_SESSION["admin"]) ?>
</p>

<div class="navigation-admin">

    <a href="index.php">Gestion des étudiants</a>

    <a href="filiere.php">Gestion des filières</a>

    <a href="niveaux.php">Gestion des niveaux</a>

    <a href="inscription.php">Voir le formulaire d'inscription</a>

    <a href="deconnexion_admin.php" class="deconnexion">
        Se déconnecter
    </a>

</div>
<div class="statistiques">

    <div class="carte-stat">
        <h3>Étudiants inscrits</h3>
        <p><?= $total_etudiants ?></p>
    </div>

    <div class="carte-stat">
        <h3>Filières</h3>
        <p><?= $total_filieres ?></p>
    </div>

    <div class="carte-stat">
        <h3>Niveaux</h3>
        <p><?= $total_niveaux ?></p>
    </div>

</div>
<h2>Liste des étudiants inscrits</h2>

<table>
    <tr>
        <th>Matricule</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Filière</th>
        <th>Niveau</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($etudiants as $etudiant) { ?>
    <tr>
        <td><?= htmlspecialchars($etudiant["matricule"]) ?></td>
        <td><?= htmlspecialchars($etudiant["nom"]) ?></td>
        <td><?= htmlspecialchars($etudiant["prenom"]) ?></td>
        <td><?= htmlspecialchars($etudiant["email"]) ?></td>
        <td><?= htmlspecialchars($etudiant["nom_filiere"]) ?></td>
        <td><?= htmlspecialchars($etudiant["nom_niveau"]) ?></td>
        <td>
            <a href="modifier_etudiant.php?id=<?= $etudiant['id'] ?>">Modifier</a>
            |
           <form action="supprimer_etudiant.php" method="POST"
      onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">

    <input type="hidden" name="id"
           value="<?= $etudiant['id'] ?>">

    <button type="submit">Supprimer</button>

</form>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>


<?php
require_once "verifier_admin.php";
require_once "config.php";


// Récupérer le mot recherché
$recherche = $_GET["recherche"] ?? "";

// Préparer la recherche
$sql = "SELECT
    etudiants.id,
    etudiants.matricule,
    etudiants.nom,
    etudiants.prenom,
    etudiants.email,
    filieres.nom_filiere,
    niveaux.nom_niveau
FROM etudiants
INNER JOIN filieres
    ON etudiants.filiere_id = filieres.id
INNER JOIN niveaux
    ON etudiants.niveau_id = niveaux.id
WHERE  CONCAT (etudiants.nom , ' ' , etudiants.prenom ) LIKE :recherche
   OR CONCAT (etudiants.prenom, ' ' , etudiants.nom) LIKE :recherche
   OR etudiants.nom LIKE :recherche
   OR etudiants.prenom LIKE :recherche
   OR etudiants.matricule LIKE :recherche
";

$requete = $connexion->prepare($sql);

$requete->execute([
    "recherche" => "%" . $recherche . "%"
]);

$etudiants = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" 
    href="style.css">
</head>
<body>

    <h1> Application de gestion des étudiants</h1> 

    <nav>
    <a href="index.php">Étudiants</a>
    <a href="filiere.php">Filières</a>
    <a href="niveaux.php">Niveaux</a>
</nav>

    <h2>Liste des étudiants</h2>

       <form method="GET"
       action="index.php"
       class="recherche-formulaire">

         <input
           type="text" name="recherche"
           placeholder="Rechercher un étudiant"
           value="<?=
           htmlspecialchars($recherche) ?>"
           >
  
           <button 
           type="submit">Recherche 
           </button>
    
</form>

    <table border="1" cellpadding="10">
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
            <td><?= htmlspecialchars($etudiant['matricule']) ?></td>
            <td><?= htmlspecialchars($etudiant['nom']) ?></td>
            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
            <td><?= htmlspecialchars($etudiant['email']) ?></td>
            <td><?= htmlspecialchars($etudiant['nom_filiere']) ?></td>
            <td><?= htmlspecialchars($etudiant['nom_niveau']) ?></td>
            <td>
    <a href="modifier_etudiant.php?id=<?= $etudiant['id'] ?>">
        Modifier
    </a>

    <a href="supprimer_etudiant.php?id=<?= $etudiant['id'] ?>"
   onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">
    Supprimer 
</a>
</td>  
        </tr>
        <?php } ?> 

    </table>

</body>
</html>

<?php
require_once "verifier_admin.php";
require_once "config.php";

// Récupérer l'identifiant
$id = $_GET["id"] ?? null;

if (!$id) {
    die("Identifiant de filière manquant.");
}

// Supprimer la filière
$requete = $connexion->prepare(
    "DELETE FROM filieres WHERE id = ?"
);

try {
    $requete->execute([$id]);

    header("Location: filiere.php");
    exit;

} catch (PDOException $e) {
    die("Impossible de supprimer cette filière : elle est peut-être utilisée par un étudiant.");
}
?>

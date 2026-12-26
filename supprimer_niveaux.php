
<?php
require_once "verifier_admin.php";
require_once "config.php";

// Récupérer l'identifiant du niveau
$id = $_GET["id"] ?? null;

if (!$id) {
    die("Identifiant du niveau manquant.");
}

// Supprimer le niveau
$requete = $connexion->prepare(
    "DELETE FROM niveaux WHERE id = ?"
);

try {
    $requete->execute([$id]);

    header("Location: niveaux.php");
    exit;

} catch (PDOException $e) {
    die("Impossible de supprimer ce niveau : il est peut-être utilisé par un étudiant.");
}
?>

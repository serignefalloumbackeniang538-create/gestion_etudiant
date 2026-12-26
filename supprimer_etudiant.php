
<?php
require_once "verifier_admin.php";
require_once "config.php";

// Vérifier que la requête utilise POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin.php");
    exit;
}

// Récupérer et vérifier l'identifiant
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: admin.php");
    exit;
}

// Préparer la suppression
$sql = "DELETE FROM etudiants WHERE id = ?";
$requete = $connexion->prepare($sql);
$requete->execute([$id]);

// Retourner au tableau de bord
header("Location: admin.php");
exit;

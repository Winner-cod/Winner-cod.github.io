<?php


$nom_serveur = "localhost";
$nom_base_de_donne = "GSTOCK";
$utilisateur = "root";
$motpass = "";

try {
    // Connexion à la base de données avec PDO
    $connexion = new PDO("mysql:host=$nom_serveur;dbname=$nom_base_de_donne", $utilisateur, $motpass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Active le mode d'erreur pour PDO

    // Ici, on ne retourne rien. On laisse $connexion disponible pour les autres fichiers.
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage()); // Si la connexion échoue, un message d'erreur est affiché
}
?>

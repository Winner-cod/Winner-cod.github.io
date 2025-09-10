<?php
session_start();
include_once 'fonction.php';

if (!empty($_GET['id'])) {
    $id = intval($_GET['id']);

    // Tu peux ajouter une vérification ici pour s'assurer qu'aucune commande ou achat ne dépend de ce fournisseur

    $result = supprimerFournisseur($id);

    $_SESSION['message']['text'] = "Fournisseur supprimé avec succès." ;
    $_SESSION['message']['type'] = "success" ;
}

header("Location: ../vue/fournisseur.php");
exit;

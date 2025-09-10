<?php
session_start();
include_once 'fonction.php';

if (!empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = supprimerCategorie($id);

    if ($result) {
        $_SESSION['message'] = [
            'text' => "Catégorie supprimée avec succès.",
            'type' => "success"
        ];
    } else {
        $_SESSION['message'] = [
            'text' => "Erreur lors de la suppression.",
            'type' => "error"
        ];
    }
}

header("Location: ../vue/categorie.php");
exit;

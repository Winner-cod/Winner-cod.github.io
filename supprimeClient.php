<?php
session_start();
include_once 'fonction.php';

if (!empty($_GET['id'])) {
    $id = intval($_GET['id']);

    if (hasVentesForClient($id)) {
        $_SESSION['message']['text'] = "Impossible de supprimer ce client, des ventes y sont liées.";
        $_SESSION['message']['type'] = "danger";
    } else {
        $result = supprimerClient($id);
        $_SESSION['message']['text'] = "Client supprimé avec succès ";
        $_SESSION['message']['type'] = "success";
    }
}

header("Location: ../vue/client.php");
exit;

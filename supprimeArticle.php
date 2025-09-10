<?php
session_start();
include 'connexion.php';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM article WHERE id = ?";
    $req = $connexion->prepare($sql);
    $req->execute([$id]);

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Article supprimé avec succès";
        $_SESSION['message']['type'] = "success";
    } else {
        $_SESSION['message']['text'] = "Aucun article supprimé";
        $_SESSION['message']['type'] = "warning";
    }
} else {
    $_SESSION['message']['text'] = "Identifiant manquant pour la suppression";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/article.php');
exit();
?>

<?php
session_start();
include 'connexion.php';

if (!empty($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        $connexion->beginTransaction();

        // Récupérer la commande pour savoir quel article et quantité déduire
        $sql = "SELECT id_article, quantite FROM commande WHERE id = ?";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([$id]);
        $commande = $stmt->fetch();

        if (!$commande) {
            throw new Exception("Commande introuvable.");
        }

        // Supprimer la commande
        $sqlDelete = "DELETE FROM commande WHERE id = ?";
        $stmtDelete = $connexion->prepare($sqlDelete);
        $stmtDelete->execute([$id]);

        if ($stmtDelete->rowCount() == 0) {
            throw new Exception("Échec de la suppression.");
        }

        // Mettre à jour la quantité de l'article (diminuer)
        $sqlUpdateArticle = "UPDATE article SET quantite = quantite - ? WHERE id = ?";
        $stmtUpdate = $connexion->prepare($sqlUpdateArticle);
        $stmtUpdate->execute([$commande['quantite'], $commande['id_article']]);

        $connexion->commit();

        $_SESSION['message']['text'] = "Commande supprimée avec succès.";
        $_SESSION['message']['type'] = "success";

    } catch (Exception $e) {
        $connexion->rollBack();
        $_SESSION['message']['text'] = "Erreur lors de la suppression : " . $e->getMessage();
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "ID de commande manquant.";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../vue/commande.php');
exit;

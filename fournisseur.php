<?php
include 'entete.php';

if (!empty($_GET['id'])) {
    $fournisseur = getFournisseur($_GET['id']);
}
?>

<div class="home-content">
    <div class="overview-boxes">
        <!-- Formulaire d'ajout / modification de fournisseur -->
        <div class="box" style="display:block;">
            <h3><?= !empty($_GET['id']) ? "Modifier un fournisseur" : "Ajouter un fournisseur" ?></h3>
            <form action="<?= !empty($_GET['id']) ? "../model/modifFournisseur.php" : "../model/ajoutFournisseur.php" ?>" method="post">
                <label for="nom">Nom</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($fournisseur['nom']) : "" ?>" type="text" name="nom" id="nom" placeholder="Veuillez saisir le nom" required>

                <input type="hidden" name="id" id="id" value="<?= !empty($_GET['id']) ? $fournisseur['id'] : "" ?>">

                <label for="prenom">Prénom</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($fournisseur['prenom']) : "" ?>" type="text" name="prenom" id="prenom" placeholder="Veuillez saisir le prénom" required>

                <label for="telephone">N° de téléphone</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($fournisseur['telephone']) : "" ?>" type="text" name="telephone" id="telephone" placeholder="Veuillez saisir le N° de téléphone" required>

                <label for="adresse">Adresse</label>
                <input value="<?= !empty($_GET['id']) ? htmlspecialchars($fournisseur['adresse']) : "" ?>" type="text" name="adresse" id="adresse" placeholder="Veuillez saisir l'adresse" required>

                <button type="submit"><?= !empty($_GET['id']) ? "Modifier" : "Ajouter" ?></button>

                <?php if (!empty($_SESSION['message']['text'])) : ?>
                    <div class="alert <?= !empty($_SESSION['message']['type']) ? $_SESSION['message']['type'] : 'info' ?>">
                        <?= $_SESSION['message']['text'] ?>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tableau des fournisseurs -->
        <div class="box" style="display:block;">
            <h3>Liste des fournisseurs</h3>
            <table class="mtable">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $fournisseurs = getAllFournisseurs(); 

                    if (!empty($fournisseurs) && is_array($fournisseurs)) {
                        foreach ($fournisseurs as $value) {
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($value['nom']) ?></td>
                                <td><?= htmlspecialchars($value['prenom']) ?></td>
                                <td><?= htmlspecialchars($value['telephone']) ?></td>
                                <td><?= htmlspecialchars($value['adresse']) ?></td>
                                <td><a href="?id=<?= $value['id'] ?>"><i class='bx bx-edit-alt'></i></a>
                                    <a href="../model/supprimeFournisseur.php?id=<?= $value['id'] ?>"
                                       onclick="return confirm('Confirmer la suppression ?')"
                                       title="Supprimer"
                                       style="color: red;">
                                        <i class='bx bx-stop-circle'></i>
                                    </a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='5'>Aucun fournisseur trouvé.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</section>

<?php include 'pied.php'; ?>

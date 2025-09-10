<?php
include 'entete.php';

// Récupérer un client si un ID est présent dans l'URL
if (!empty($_GET['id'])) {
    $client = getClient($_GET['id']);
}
?>

<div class="home-content">
    <div class="overview-boxes">
        <!-- Formulaire d'ajout/modification de client -->
        <div class="box" style="display:block;">
            <h3><?= !empty($_GET['id']) ? "Modifier un client" : "Ajouter un client" ?></h3>
            <form action="<?= !empty($_GET['id']) ? "../model/modifClient.php" : "../model/ajoutClient.php" ?>" method="post">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Veuillez saisir le nom"
                    value="<?= !empty($_GET['id']) ? htmlspecialchars($client['nom']) : "" ?>" required>

                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" placeholder="Veuillez saisir le prénom"
                    value="<?= !empty($_GET['id']) ? htmlspecialchars($client['prenom']) : "" ?>" required>

                <label for="telephone">N° de téléphone</label>
                <input type="text" name="telephone" id="telephone" placeholder="Veuillez saisir le N° de téléphone"
                    value="<?= !empty($_GET['id']) ? htmlspecialchars($client['telephone']) : "" ?>" required>

                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="adresse" placeholder="Veuillez saisir l'adresse"
                    value="<?= !empty($_GET['id']) ? htmlspecialchars($client['adresse']) : "" ?>" required>

                <input type="hidden" name="id" id="id"
                    value="<?= !empty($_GET['id']) ? $client['id'] : "" ?>">

                <button type="submit"><?= !empty($_GET['id']) ? "Modifier" : "Ajouter" ?></button>

                <?php if (!empty($_SESSION['message']['text'])) : ?>
                    <div class="alert <?= !empty($_SESSION['message']['type']) ? $_SESSION['message']['type'] : 'info' ?>">
                    <?= $_SESSION['message']['text'] ?>
                    </div>
                    <?php unset($_SESSION['message']);  ?>
                <?php endif; ?>

            </form>
        </div>

        <div class="box" style="display:block;">
            <h3>Liste des clients</h3>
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
                    $clients = getAllClients(); // On suppose que cette fonction existe

                    if (!empty($clients) && is_array($clients)) {
                        foreach ($clients as $value) {
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($value['nom']) ?></td>
                                <td><?= htmlspecialchars($value['prenom']) ?></td>
                                <td><?= htmlspecialchars($value['telephone']) ?></td>
                                <td><?= htmlspecialchars($value['adresse']) ?></td>
                                <td><a href="?id=<?= $value['id'] ?>"><i class='bx bx-edit-alt'></i></a>
                                    <a href="../model/supprimeClient.php?id=<?= $value['id'] ?>"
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
                        echo "<tr><td colspan='5'>Aucun client trouvé.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</section>

<?php include 'pied.php'; ?>

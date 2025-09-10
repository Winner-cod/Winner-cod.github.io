<?php
include 'entete.php';

// Récupération d'une catégorie si un id est passé
if (!empty($_GET['id'])) {
    $categorie = getCategorie($_GET['id']);
}
?>

<div class="home-content">
    <div class="overview-boxes" >
        <!-- FORMULAIRE D'AJOUT / MODIFICATION -->
        <div class="box" style="display:block;">
            <h3><?= !empty($_GET['id']) ? "Modifier une catégorie" : "Ajouter une catégorie" ?></h3>
            <form action="<?= !empty($_GET['id']) ? "../model/modifCategorie.php" : "../model/ajoutCategorie.php" ?>" method="post">
                <label for="libelle_categorie">Libellé</label>
                <input 
                    type="text" 
                    name="libelle_categorie" 
                    id="libelle_categorie" 
                    placeholder="Veuillez saisir le libellé" 
                    value="<?= !empty($_GET['id']) ? htmlspecialchars($categorie['libelle_categorie']) : "" ?>"
                    required
                >

                <input 
                    type="hidden" 
                    name="id" 
                    id="id" 
                    value="<?= !empty($_GET['id']) ? $categorie['id'] : "" ?>"
                >

                <button type="submit"><?= !empty($_GET['id']) ? "Modifier" : "Ajouter" ?></button>

                <?php if (!empty($_SESSION['message']['text'])) : ?>
                    <div class="alert <?= $_SESSION['message']['type'] ?>">
                        <?= $_SESSION['message']['text'] ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        
        <div class="box" style="display:block;">
            <h3>Liste des catégories</h3>
            <table class="mtable">
                <thead>
                    <tr>
                        <th>Libellé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $categories = getAllCategories(); 

                    if (!empty($categories) && is_array($categories)) {
                        foreach ($categories as $value) :
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($value['libelle_categorie']) ?></td>
                                <td>
                                    <a href="?id=<?= $value['id'] ?>" title="Modifier"><i class='bx bx-edit-alt'></i></a>

                                    <a href="../model/supprimeCategorie.php?id=<?= $value['id'] ?>" 
                                       onclick="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')" 
                                       title="Supprimer" 
                                       style="color: red;">
                                        <i class='bx bx-stop-circle'></i>
                                    </a>
                                </td>
                            </tr>
                    <?php
                        endforeach;
                    } else {
                        echo "<tr><td colspan='2'>Aucune catégorie trouvée.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</section>

<?php include 'pied.php'; ?>

<?php
include 'entete.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 7;
$offset = ($page - 1) * $limit;

// Récupération des critères de recherche (sécurisation basique)
$searchData = [
    'nom_article' => $_GET['nom_article'] ?? '',
    'id_categorie' => $_GET['id_categorie'] ?? '',
    'date_fabrication' => $_GET['date_fabrication'] ?? '',
];

// Si on modifie un article, récupérer ses infos
$article = [];
if (!empty($_GET['id'])) {
    $article = getArticle($_GET['id']);
}

// Récupération des articles selon recherche + pagination
$articles = getArticle(null, $searchData, $limit, $offset);
$count = countArticle($searchData);
$total_articles = $count['total'] ?? 0;
$total_pages = ceil($total_articles / $limit);
?>

<div class="home-content">
    <div class="overview-boxes">

        <!-- Formulaire ajout / modification article -->
        <div class="box">
            <form action="<?= !empty($article) ? "../model/modifArticle.php" : "../model/ajoutArticle.php" ?>" method="post" enctype="multipart/form-data">
                <label for="nom_article">Nom de l'article</label>
                <input type="text" name="nom_article" id="nom_article" placeholder="Veuillez saisir le nom" value="<?= htmlspecialchars($article['nom_article'] ?? '') ?>">
                <input type="hidden" name="id" value="<?= htmlspecialchars($article['id'] ?? '') ?>">

                <label for="id_categorie">Catégorie</label>
                <select name="id_categorie" id="id_categorie">
                    <option value="">--Choisir une catégorie--</option>
                    <?php
                    $categories = getCategorie();
                    foreach ($categories as $cat) {
                        $selected = (!empty($article['id_categorie']) && $article['id_categorie'] == $cat['id']) ? "selected" : "";
                        echo "<option value='{$cat['id']}' $selected>" . htmlspecialchars($cat['libelle_categorie']) . "</option>";
                    }
                    ?>
                </select>

                <label for="quantite">Quantité</label>
                <input type="number" name="quantite" id="quantite" placeholder="Veuillez saisir la quantité" value="<?= htmlspecialchars($article['quantite'] ?? '') ?>">

                <label for="prix_unitaire">Prix unitaire</label>
                <input type="number" name="prix_unitaire" id="prix_unitaire" placeholder="Veuillez saisir le prix" value="<?= htmlspecialchars($article['prix_unitaire'] ?? '') ?>">

                <label for="date_fabrication">Date de fabrication</label>
                <input type="datetime-local" name="date_fabrication" id="date_fabrication" value="<?= !empty($article['date_fabrication']) ? date('Y-m-d\TH:i', strtotime($article['date_fabrication'])) : '' ?>">

                <label for="date_expiration">Date d'expiration</label>
                <input type="datetime-local" name="date_expiration" id="date_expiration" value="<?= !empty($article['date_expiration']) ? date('Y-m-d\TH:i', strtotime($article['date_expiration'])) : '' ?>">

                <button type="submit">Valider</button>

                <?php if (!empty($_SESSION['message']['text'])): ?>
                    <div class="alert <?= htmlspecialchars($_SESSION['message']['type']) ?>">
                        <?= htmlspecialchars($_SESSION['message']['text']) ?>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
            </form>
        </div>

        <!-- Recherche et liste des articles -->
        <div class="box" style="display:block;">
            <form method="get" action="">
                <input type="text" name="nom_article" placeholder="Nom de l'article" value="<?= htmlspecialchars($_GET['nom_article'] ?? '') ?>">

                <select name="id_categorie">
                    <option value="">--Catégorie--</option>
                    <?php
                    foreach ($categories as $cat) {
                        $selected = (($_GET['id_categorie'] ?? '') == $cat['id']) ? "selected" : "";
                        echo "<option value='{$cat['id']}' $selected>" . htmlspecialchars($cat['libelle_categorie']) . "</option>";
                    }
                    ?>
                </select>

                <input type="date" name="date_fabrication" value="<?= htmlspecialchars($_GET['date_fabrication'] ?? '') ?>">

                <button type="submit">Rechercher</button>
                <a href="article.php" style="margin-left:10px;">Réinitialiser</a>
            </form>

            <br>

            <table class="mtable">
                <thead>
                    <tr>
                        <th>Nom article</th>
                        <th>Catégorie</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Date fabrication</th>
                        <th>Date expiration</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($articles)): ?>
                        <?php foreach ($articles as $value): ?>
                            <tr>
                                <td><?= htmlspecialchars($value['nom_article']) ?></td>
                                <td><?= htmlspecialchars($value['libelle_categorie']) ?></td>
                                <td><?= htmlspecialchars($value['quantite']) ?></td>
                                <td><?= htmlspecialchars($value['prix_unitaire']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($value['date_fabrication'])) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($value['date_expiration'])) ?></td>
                                <td>
                                    <a href="?id=<?= $value['id'] ?>"><i class="bx bx-edit-alt"></i></a>
                                    <a href="../model/supprimeArticle.php?id=<?= $value['id'] ?>" onclick="return confirm('Supprimer cet article ?')"><i class='bx bx-stop-circle' style="color:red"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center;">Aucun article trouvé</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&nom_article=<?= urlencode($_GET['nom_article'] ?? '') ?>&id_categorie=<?= urlencode($_GET['id_categorie'] ?? '') ?>&date_fabrication=<?= urlencode($_GET['date_fabrication'] ?? '') ?>">&laquo; Précédent</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a class="<?= ($i == $page) ? "active" : "" ?>" href="?page=<?= $i ?>&nom_article=<?= urlencode($_GET['nom_article'] ?? '') ?>&id_categorie=<?= urlencode($_GET['id_categorie'] ?? '') ?>&date_fabrication=<?= urlencode($_GET['date_fabrication'] ?? '') ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>&nom_article=<?= urlencode($_GET['nom_article'] ?? '') ?>&id_categorie=<?= urlencode($_GET['id_categorie'] ?? '') ?>&date_fabrication=<?= urlencode($_GET['date_fabrication'] ?? '') ?>">Suivant &raquo;</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

</section>

<?php
include 'pied.php';
?>

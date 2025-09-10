<?php
include 'entete.php';

// Si pas connecté, rediriger vers login
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
?>

<style>
.text {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center; /* centrage vertical */
    height: 100vh; /* prend toute la hauteur de la fenêtre */
    gap: 20px;
    text-align: center;
}
.lien {
    text-decoration: none;
    color: black;
    background-color: blanchedalmond;
    padding: 10px 20px;
    border-radius: 5px;
}
.lien:hover{
    background-color: #e1d69cff;
}
</style>

<div class="text">
<?php if (isset($_SESSION['username'])) : ?>
    <h1>Bienvenue sur la page d'accueil, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
<?php else : ?>
    <h1>Bienvenue sur la page d'accueil 👋</h1>
<?php endif; ?>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
        <a class="lien" href="dashboard.php">Accéder au Dashboard</a>
    <?php endif; ?>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'membre') : ?>
        <p>Vous n'êtes pas admin donc vous n'êtes pas autoriser à accéder au Dashboard.</p>
    <?php endif; ?>
</div>

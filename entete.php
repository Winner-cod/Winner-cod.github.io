<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../model/fonction.php';

// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['mail']) || isset($_SESSION['role']);

// Liste des pages accessibles sans connexion
$allowedPages = ['login.php', 'signup.php'];

$currentPage = basename($_SERVER['PHP_SELF']);

if (!$isLoggedIn && !in_array($currentPage, $allowedPages)) {
    header("Location: login.php");
    exit();
}

// Vérifie si c'est un admin
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8" />
    <title>
        <?php
        echo ucfirst(str_replace(".php", "", basename($_SERVER['PHP_SELF'])));
        ?>
    </title>
    <link rel="stylesheet" href="../public/css/style.css" />
    <!-- Boxicons CDN Link -->
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>

<body>



    <div class="sidebar hidden-print">
        <div class="logo-details">
            <i class="bx bxl-c-plus-plus"></i>
            <span class="logo_name"><b>GERMA-66</b></span>
        </div>
        <ul class="nav-links">
            <li>
                   
                <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF'])=="dashboard.php" ? "active" : "" ?> ">
                    <i class="bx bx-grid-alt"></i>
                    <span class="links_name"><b>Dashboard</b></span>
                </a>
                       
            </li>
            <li>
                    <a href="vente.php" class="<?php echo basename($_SERVER['PHP_SELF'])=="vente.php" ? "active" : "" ?> ">
                        <i class='bx bx-shopping-bag'></i>
                        <span class="links_name"><b>Vente</b></span>
                    </a>
            </li>
            <li>
                <a href="client.php" class="<?php echo basename($_SERVER['PHP_SELF'])=="client.php" ? "active" : "" ?> ">
                    <i class="bx bx-user"></i>
                    <span class="links_name"><b>Client</b></span>
                </a>
            </li>
            <li>
                <a href="article.php"  class="<?php echo basename($_SERVER['PHP_SELF'])=="article.php" ? "active" : "" ?> ">
                    <i class="bx bx-box"></i>
                    <span class="links_name"><b>Stock</b></span>
                </a>
            </li>
            <li>
                <a href="fournisseur.php"  class="<?php echo basename($_SERVER['PHP_SELF'])=="fournisseur.php" ? "active" : "" ?> ">
                    <i class="bx bx-user"></i>
                    <span class="links_name"><b>Fournisseur</b></span>
                </a>
            </li>
            <li>
                <a href="commande.php"  class="<?php echo basename($_SERVER['PHP_SELF'])=="commande.php" ? "active" : "" ?> ">
                    <i class="bx bx-list-ul"></i>
                    <span class="links_name"><b>Commandes</b></span>
                </a>
            </li>
            <li>
                <a href="categorie.php"  class="<?php echo basename($_SERVER['PHP_SELF'])=="categorie.php" ? "active" : "" ?> ">
                    <i class="bx bx-list-ul"></i>
                    <span class="links_name"><b>Catégorie</b></span>
                </a>
            </li>
           
            
           <li>
                <a href="signup.php"  class="<?php echo basename($_SERVER['PHP_SELF'])=="signup.php" ? "active" : "" ?> ">
                    <i class="bx bx-user"></i>
                    <span class="links_name"><b>Sign up</b></span>
                 </a>
            </li>

            <li>
                <a href="login.php"  class="<?php echo basename($_SERVER['PHP_SELF'])=="login.php" ? "active" : "" ?> ">
                    <i class="bx bx-user"></i>
                    <span class="links_name"><b>Login</b></span>
                </a>
            </li>
                        
           
            <li class="log_out">
    <a href="logout.php">
        <i class="bx bx-log-out"></i>
        <span class="links_name">Déconnexion</span>
    </a>
</li>


            
        </ul>
    </div>
    <section class="home-section">
        <nav class="hidden-print">
            <div class="sidebar-button">
                <i class="bx bx-menu sidebarBtn"></i>
                <span class="dashboard">
                    <?php
                    echo ucfirst(str_replace(".php", "", basename($_SERVER['PHP_SELF'])));
                    ?>
                </span>
            </div>
            
            <div class="profile-details">
                <i class="bx bx-user"></i>
                <span class="admin_name"><?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?></span>
            </div>
        </nav>
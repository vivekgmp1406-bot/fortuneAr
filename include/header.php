
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$isHome = ($currentPage === 'index.php');
?>

<header class="site-header">
<header class="header" id="header">
    <div class="container">
        <div class="nav-wrapper">


            <a href="index.php" class="logo">
                <img src="assets/image/Logo-01.png" alt="Fortune Architects Logo" class="logo-img">
                <h1>FORTUNE<span>ARCHITECTS</span></h1>
            </a>

            <nav class="nav-menu" id="navMenu">
                <a href="<?php echo $isHome ? '#projects' : 'index.php#projects'; ?>" class="nav-link">Projects</a>
                <a href="<?php echo $isHome ? '#about' : 'index.php#about'; ?>" class="nav-link">About</a>
                <a href="<?php echo $isHome ? '#services' : 'index.php#services'; ?>" class="nav-link">Services</a>
                <a href="<?php echo $isHome ? '#contacts' : 'index.php#contacts'; ?>" class="nav-link">Contacts</a>
            </nav>

                <div class="nav-actions">
                    <button class="mobile-menu-toggle" aria-label="Menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>
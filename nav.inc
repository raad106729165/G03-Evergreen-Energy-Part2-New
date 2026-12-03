<?php
/*
 * File:    nav.inc
 * Author:  Marwah, Group G03
 * Purpose: Shared navigation bar for every page. Highlights the page the
 *          visitor is on (class="active" + aria-current) automatically.
 * Usage:   <?php include 'nav.inc'; ?>  (inside header.inc)
 */

// Which page is being viewed
$current_page = basename($_SERVER['PHP_SELF']);

// Navigation links - from file name to link text
$nav_links = [
    'index.php' => 'Home',
    'jobs.php'  => 'Job Description',
    'apply.php' => 'Apply',
    'about.php' => 'About Us',
]

// process_eoi.php is part of applying, so keep "Apply" highlighted there too
if ($current_page === 'process_eoi.php') {
    $current_page = 'apply.php';
}
?>
<nav class="nav-container" aria-label="Main navigation">
    <!-- Brand: logo and company name, linking to the home page -->
    <a href="index.php" class="nav-brand">
        <span class="nav-logo">
            <img src="images/logo.png" alt="" width="400" height="400">
        </span>
        <span class="brand-text">
            <span class="brand-name">Evergreen Energy</span>
            <span class="brand-tagline">Sustainable Energy Solutions</span>
        </span>
    </a>
    <ul class="nav-links">
        <?php foreach ($nav_links as $file => $label): ?>
            <?php if ($file === $current_page): ?>
                <li><a href="<?php echo $file; ?>" class="active" aria-current="page"><?php echo $label; ?></a></li>
            <?php else: ?>
                <li><a href="<?php echo $file; ?>"><?php echo $label; ?></a></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</nav>

<?php
/*
 * File:    header.inc
 * Authors: Group G03 (navigation bar by Marwah & Rayahen Raad)
 * Purpose: Shared site header and navigation bar for every page.
 *          Highlights the page the visitor is on (class="active" +
 *          aria-current) automatically - no setup needed on each page.
 * Usage:   <?php include 'header.inc'; ?>
 * Converted to .inc File By: Marwah Nasir 
 */

// Which page is being viewed (e.g. "jobs.php")
$nav_current = basename($_SERVER['PHP_SELF']);

// process_eoi.php is part of applying, so keep "Apply" highlighted there too
if ($nav_current === 'process_eoi.php') {
    $nav_current = 'apply.php';
}

// Navigation links - file name => link text
$nav_links = [
    'index.php' => 'Home',
    'jobs.php'  => 'Job Description',
    'apply.php' => 'Apply',
    'about.php' => 'About Us',
    'login.php' => 'Login',
];
?>
<header id="site-header">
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
                <?php if ($file === $nav_current): ?>
                    <li><a href="<?php echo $file; ?>" class="active" aria-current="page"><?php echo $label; ?></a></li>
                <?php else: ?>
                    <li><a href="<?php echo $file; ?>"><?php echo $label; ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>

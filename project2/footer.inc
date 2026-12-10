<?php
// footer.inc - shared site footer for every page (Done by Marwah Nasir).

// Page links: file => link text
$footer_pages = [
    'index.php' => 'Home',
    'jobs.php'  => 'Job Description',
    'apply.php' => 'Apply',
    'about.php' => 'About Us',
    'login.php' => 'Login',
];

// Quick links: URL => link text
$footer_links = [
    'https://github.com/raad106729165/G03-Sustainable-Energy-Solutions-Company' => 'GitHub repository (Part 1)',
    // Part 2 GitHub repository link added by Rayahen Raad.
    'https://github.com/raad106729165/G03-Evergreen-Energy-Part2-New' => 'GitHub repository (Part 2)',
    'https://dragqon.atlassian.net/jira/software/projects/G03/boards/4/backlog' => 'Jira board',
    'https://raad106729165.github.io/G03-Sustainable-Energy-Solutions-Company/' => 'Live website',
];

// Contact details: label, link, text shown
$footer_contacts = [
    ['Email',   'mailto:info@evergreenenergy.com',    'info@evergreenenergy.com'],
    ['Support', 'mailto:support@evergreenenergy.com', 'support@evergreenenergy.com'],
    ['Phone',   'tel:+61390000000',                   '+61 3 9000 0000'],
];

$page_files = array_keys($footer_pages);
$link_urls  = array_keys($footer_links);
$rows       = max(count($footer_pages), count($footer_links), count($footer_contacts));
?>
    <!-- ===== Shared footer (designed by Marwah and edited by Rayahen Raad) ===== -->
    <footer id="site-footer">
        <div class="footer-container">
            <!-- Left: logo, motto and copyright -->
            <div class="footer-left">
                <img src="images/evergreen-footer.png" alt="Evergreen Energy logo" class="footer-logo">
                <p class="footer-motto">Sustainable energy for a greener future.</p>
                <p class="footer-copy">&copy; 2026 Evergreen Energy | Group G03, COS10026 Web Technology Project</p>
            </div>

            <!-- Right: page links, quick links and contact details -->
            <div class="footer-right">
                <table class="footer-table">
                    <tr>
                        <th scope="col">Pages</th>
                        <th scope="col">Quick Links</th>
                        <th scope="col">Contact Us</th>
                    </tr>
                    <?php for ($i = 0; $i < $rows; $i++): ?>
                    <tr>
                        <td><?php if (isset($page_files[$i])): ?><a href="<?php echo $page_files[$i]; ?>"><?php echo $footer_pages[$page_files[$i]]; ?></a><?php endif; ?></td>
                        <td><?php if (isset($link_urls[$i])): ?><a href="<?php echo $link_urls[$i]; ?>"><?php echo $footer_links[$link_urls[$i]]; ?></a><?php endif; ?></td>
                        <td><?php if (isset($footer_contacts[$i])): ?><?php echo $footer_contacts[$i][0]; ?>: <a href="<?php echo $footer_contacts[$i][1]; ?>"><?php echo $footer_contacts[$i][2]; ?></a><?php endif; ?></td>
                    </tr>
                    <?php endfor; ?>
                </table>
            </div>
        </div>
    </footer>
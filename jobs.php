<?php
// Connect to the database using the shared settings file
require_once("settings.php");
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Explore career opportunities at Evergreen Energy Sustainable Energy Solutions.">
    <meta name="keywords" content="Evergreen Energy, jobs, renewable energy, web developer, UX/UI designer">
    <meta name="author" content="Group 3">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jobs | Evergreen Energy</title>

    <!-- External CSS stylesheet -->
    <link rel="stylesheet" href="styles.css">

    <!-- Embedded CSS example -->
    <style>
        .career-intro {
            background-color: #e8f2e5;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 5px solid #287a3d;
        }
    </style>
</head>

<body class="jobs">

    <a href="#main" class="skip-link">Skip to main content</a>

    <!-- ===== Shared header and navigation (to be replaced by header.inc) ===== -->
    <header id="site-header">
        <nav class="nav-container" aria-label="Main navigation">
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
                <li><a href="index.php">Home</a></li>
                <li><a href="jobs.php" class="active" aria-current="page">Job Description</a></li>
                <li><a href="apply.php">Apply</a></li>
                <li><a href="about.php">About Us</a></li>
            </ul>
        </nav>
    </header>

    <main id="main">

        <!-- Career introduction -->
        <section class="career-intro">
            <h1>Build Your Career With Us</h1>
            <p>
                At Evergreen Energy Sustainable Energy Solutions, we believe
                technology and innovation can help create a cleaner future.
                We support sustainable energy solutions and use digital
                technology to share information about renewable energy projects.
            </p>
            <p>
                We are looking for talented people who want to help us build
                accessible websites and inclusive digital experiences that
                inform the public about clean energy and community programs.
            </p>
        </section>

        <!-- Additional information -->
        <aside class="career-aside">
            <h2>Why Join Us?</h2>
            <ul>
                <li>Flexible hybrid work arrangements.</li>
                <li>Five paid volunteering days each year for environmental projects.</li>
                <li>An annual budget for learning, training and certifications.</li>
            </ul>
            <h3>Inclusive Employment</h3>
            <p>
                We encourage applications from Aboriginal and Torres Strait
                Islander peoples. We aim to work respectfully with First Nations
                communities on renewable energy projects on Country and value
                their knowledge and perspectives.
            </p>
        </aside>

        <!-- Available job opportunities, loaded from the jobs table -->
        <section class="job-listings">

            <h2>Current Job Opportunities</h2>
            <p>
                Explore our available positions and find an opportunity that
                matches your experience, skills and interests.
            </p>

<?php
if (!$conn) {
    // Database could not be reached
    echo "<p>Sorry, job listings are unavailable right now. Please try again later.</p>";
} else {
    $query  = "SELECT * FROM jobs ORDER BY job_ref";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        // One job card for each row in the jobs table
        while ($job = mysqli_fetch_assoc($result)) {
            $ref   = htmlspecialchars($job["job_ref"]);
            $title = htmlspecialchars($job["title"]);
?>
            <article class="job-card">
                <h3><?php echo $title; ?></h3>
                <section>
                    <h4>Position Details</h4>
                    <dl class="job-details">
                        <dt>Reference Number:</dt>
                        <dd><?php echo $ref; ?></dd>
                        <dt>Salary:</dt>
                        <dd><?php echo htmlspecialchars($job["salary"]); ?></dd>
                        <dt>Reporting Line:</dt>
                        <dd><?php echo htmlspecialchars($job["reporting_line"]); ?></dd>
                    </dl>
                </section>
                <section>
                    <h4>About the Role</h4>
                    <p><?php echo htmlspecialchars($job["about_role"]); ?></p>
                </section>
                <section>
                    <h4>Key Responsibilities</h4>
                    <ol>
                    <?php foreach (explode("|", $job["responsibilities"]) as $item) {
                        echo "<li>" . htmlspecialchars(trim($item)) . "</li>";
                    } ?>
                    </ol>
                </section>
                <section>
                    <h4>Essential Requirements</h4>
                    <ul>
                    <?php foreach (explode("|", $job["essential_req"]) as $item) {
                        echo "<li>" . htmlspecialchars(trim($item)) . "</li>";
                    } ?>
                    </ul>
                </section>
                <section>
                    <h4>Preferable Requirements</h4>
                    <ul>
                    <?php foreach (explode("|", $job["preferable_req"]) as $item) {
                        echo "<li>" . htmlspecialchars(trim($item)) . "</li>";
                    } ?>
                    </ul>
                </section>
                <p class="apply-link">
                    <a class="button" href="apply.php">Apply for <?php echo $title; ?></a>
                </p>
            </article>
<?php
        }
        mysqli_free_result($result);
    } else {
        echo "<p>There are no job openings at the moment. Please check back soon.</p>";
    }
    mysqli_close($conn);
}
?>

        </section>

        <!-- Application instructions -->
        <section class="application-steps">
            <h2>How to Apply</h2>
            <!-- Inline CSS example (the one inline style on this page) -->
            <p style="font-weight: bold;">Follow these steps to apply for a position:</p>
            <ol>
                <li>Read the job descriptions and requirements carefully.</li>
                <li>Choose the position that matches your skills and interests.</li>
                <li>Write down the correct five-character reference number.</li>
                <li>Open the application form and enter the job reference.</li>
                <li>Check your details before submitting your application.</li>
            </ol>
            <p>
                <a class="button" href="apply.php">Go to Application Form</a>
            </p>
        </section>

        <p class="page-sources">Sources and acknowledgements: the image credits and HTML and CSS references for this site are listed on the <a href="about.php#ack-heading">About Us page</a>.</p>
    </main>

    <!-- ===== Shared footer (to be replaced by footer.inc) ===== -->
    <footer id="site-footer">
        <div class="footer-container">
            <div class="footer-left">
                <img src="images/evergreen-footer.png" alt="Evergreen Energy logo" class="footer-logo">
                <p class="footer-motto">Sustainable energy for a greener future.</p>
                <p class="footer-copy">&copy; 2026 Evergreen Energy | Group G03, COS10026 Web Technology Project</p>
            </div>
            <div class="footer-right">
                <table class="footer-table">
                    <tr>
                        <th scope="col">Pages</th>
                        <th scope="col">Quick Links</th>
                        <th scope="col">Contact Us</th>
                    </tr>
                    <tr>
                        <td><a href="index.php">Home</a></td>
                        <td><a href="https://github.com/raad106729165/G03-Sustainable-Energy-Solutions-Company">GitHub repository</a></td>
                        <td>Email: <a href="mailto:info@evergreenenergy.com">info@evergreenenergy.com</a></td>
                    </tr>
                    <tr>
                        <td><a href="jobs.php">Job Description</a></td>
                        <td><a href="https://dragqon.atlassian.net/jira/software/projects/G03/boards/4/backlog">Jira board</a></td>
                        <td>Support: <a href="mailto:support@evergreenenergy.com">support@evergreenenergy.com</a></td>
                    </tr>
                    <tr>
                        <td><a href="apply.php">Apply</a></td>
                        <td><a href="https://raad106729165.github.io/G03-Sustainable-Energy-Solutions-Company/">Live website</a></td>
                        <td>Phone: <a href="tel:+61390000000">+61 3 9000 0000</a></td>
                    </tr>
                    <tr>
                        <td><a href="about.php">About Us</a></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
    </footer>

</body>
</html>

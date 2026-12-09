<?php
/*
 * File: jobs.php
 * Author: Zainab Umar, Group G03
 * Purpose: Job Description page. Loads every job from the jobs table
 *          in the database and shows one job card for each job.
 * Part 1: jobs.html written by Zainab Umar; the Renewable Energy Project
 *         Engineer and Data Analyst job cards were added by Marwah.
 * Part 2: converted to PHP and connected to the database by Zainab Umar.
 */

// Connect to the database using the shared settings file
require_once("settings.php");

// stop mysqli from crashing the page so we can show our own message instead
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

// The word typed in the search bar (jobs.php?search=...), empty if no search
$search = "";
if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

// Prints a list stored as items separated by | in the database
// $text = the text from the database, $tag = "ul" or "ol"
function print_list($text, $tag)
{
    echo "<$tag>\n";
    $items = explode("|", $text);
    foreach ($items as $item) {
        echo "<li>" . htmlspecialchars(trim($item)) . "</li>\n";
    }
    echo "</$tag>\n";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Explore career opportunities at Evergreen Energy Sustainable Energy Solutions.">
    <meta name="keywords" content="Evergreen Energy, jobs, renewable energy, web developer, UX/UI designer">
    <meta name="author" content="Zainab Umar, Group G03">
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
        .job-card summary {
            cursor: pointer;
            font-weight: bold;
            color: #287a3d;
            margin: 10px 0;
        }
    </style>
</head>

<body class="jobs">

    <a href="#main" class="skip-link">Skip to main content</a>

    <?php
    // Shared header and navigation, with "Job Description" highlighted
    $current_page = "jobs";
    include "header.inc";
    ?>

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

            <!-- Search bar: searches the jobs table in the database -->
            <form class="job-search" method="get" action="jobs.php" role="search">
                <label for="search">Search jobs:</label>
                <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="e.g. developer, WD101, solar">
                <input type="submit" value="Search">
<?php if ($search != "") { ?>
                <a href="jobs.php">Show all jobs</a>
<?php } ?>
            </form>

<?php
if (!$conn) {
    // Database could not be reached
    echo "<p>Sorry, job listings are unavailable right now. Please try again later.</p>";
} else {
    if ($search != "") {
        // Search the title, reference and description columns.
        // A prepared statement keeps the typed word from changing the SQL.
        $like = "%" . $search . "%";
        $stmt = $conn->prepare("SELECT * FROM jobs
            WHERE title LIKE ? OR job_ref LIKE ? OR about_role LIKE ?
               OR responsibilities LIKE ? OR essential_req LIKE ? OR preferable_req LIKE ?
            ORDER BY job_id");
        $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $query  = "SELECT * FROM jobs ORDER BY job_id";
        $result = mysqli_query($conn, $query);
    }

    if ($result && mysqli_num_rows($result) > 0) {
        if ($search != "") {
            echo "<p>Showing " . mysqli_num_rows($result) . " job(s) matching \"" . htmlspecialchars($search) . "\".</p>";
        }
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
                <!-- Innovation: the lists are hidden until the visitor clicks, so the page is shorter -->
                <details>
                    <summary>Show responsibilities and requirements</summary>
                    <section>
                        <h4>Key Responsibilities</h4>
                        <?php print_list($job["responsibilities"], "ol"); ?>
                    </section>
                    <section>
                        <h4>Essential Requirements</h4>
                        <?php print_list($job["essential_req"], "ul"); ?>
                    </section>
                    <section>
                        <h4>Preferable Requirements</h4>
                        <?php print_list($job["preferable_req"], "ul"); ?>
                    </section>
                </details>
                <p class="apply-link">
                    <a class="button" href="apply.php?ref=<?php echo $ref; ?>">Apply for <?php echo $title; ?></a>
                </p>
            </article>
<?php
        }
    } else {
        if ($search != "") {
            echo "<p>No jobs found for \"" . htmlspecialchars($search) . "\". Try another word, or <a href=\"jobs.php\">show all jobs</a>.</p>";
        } else {
            echo "<p>There are no job openings at the moment. Please check back soon.</p>";
        }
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

    <?php
    // Shared footer
    include "footer.inc";
    ?>

</body>
</html>

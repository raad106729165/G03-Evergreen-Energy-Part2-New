<?php
// process_eoi.php - validates the apply form and saves it in the eoi table.
// Author: Hiba Imran, Group G03

// Block direct URL access: only accept a form submission
if (!isset($_POST["jobref"])) {
    header("Location: apply.php");
    exit();
}

require_once "settings.php";

// Session: used to send errors and answers back to apply.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sanitise: trim, strip slashes, escape HTML
function clean($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$jobref      = clean($_POST["jobref"]);
$firstname   = clean($_POST["firstname"] ?? "");
$lastname    = clean($_POST["lastname"] ?? "");
$dob         = clean($_POST["dob"] ?? "");
$gender      = clean($_POST["gender"] ?? "");
$street      = clean($_POST["street"] ?? "");
$suburb      = clean($_POST["suburb"] ?? "");
$state       = clean($_POST["state"] ?? "");
$postcode    = clean($_POST["postcode"] ?? "");
$email       = clean($_POST["email"] ?? "");
$phone       = clean($_POST["phone"] ?? "");
$otherskills = clean($_POST["otherskills"] ?? "");
$skills      = $_POST["skills"] ?? [];

// Validate
$errors = [];
$postcode_start = ["VIC" => "38", "NSW" => "12", "QLD" => "49", "NT" => "0",
                   "WA" => "6", "SA" => "5", "TAS" => "7", "ACT" => "02"];

if (!preg_match("/^[A-Za-z0-9]{5}$/", $jobref))      $errors[] = "Select a job reference number.";
if (!preg_match("/^[A-Za-z]{1,20}$/", $firstname))   $errors[] = "First name: letters only, max 20.";
if (!preg_match("/^[A-Za-z]{1,20}$/", $lastname))    $errors[] = "Last name: letters only, max 20.";

if (preg_match("/^(\d{4})-(\d{2})-(\d{2})$/", $dob, $d) && checkdate($d[2], $d[3], $d[1])) {
    $age = date("Y") - $d[1] - (date("md") < $d[2] . $d[3] ? 1 : 0);
    if ($age < 15 || $age > 80) $errors[] = "You must be between 15 and 80 years old.";
} else {
    $errors[] = "Enter a valid date of birth.";
}

if (!in_array($gender, ["female", "male", "undisclosed"])) $errors[] = "Select a gender.";
if ($street == "" || strlen($street) > 40)                 $errors[] = "Street: required, max 40 characters.";
if ($suburb == "" || strlen($suburb) > 40)                 $errors[] = "Suburb: required, max 40 characters.";

if (!isset($postcode_start[$state])) {
    $errors[] = "Select a state.";
} elseif (!preg_match("/^\d{4}$/", $postcode) || strpos($postcode_start[$state], $postcode[0]) === false) {
    $errors[] = "Postcode must be 4 digits and match the state.";
}

if (!preg_match("/^[^@\s]+@[^@\s]+\.[a-z]{2,}$/i", $email)) $errors[] = "Enter a valid email address.";
if (!preg_match("/^\d{8,12}$/", $phone))                     $errors[] = "Phone: 8 to 12 digits.";
if (!is_array($skills) || count($skills) == 0)               $errors[] = "Tick at least one skill.";

// Connect to the database
mysqli_report(MYSQLI_REPORT_OFF);   // show our own message instead of crashing
$conn = mysqli_connect($host, $user, $pwd, $sql_db);
if (!$conn) {
    $errors[] = "We could not connect to our database. Please try again later.";
}

if (empty($errors)) {
    // Create the eoi table if it does not exist
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS eoi (
        EOInumber INT AUTO_INCREMENT PRIMARY KEY,
        job_ref CHAR(5) NOT NULL, first_name VARCHAR(20) NOT NULL, last_name VARCHAR(20) NOT NULL,
        dob DATE NOT NULL, gender VARCHAR(12) NOT NULL, street VARCHAR(40) NOT NULL,
        suburb VARCHAR(40) NOT NULL, state VARCHAR(3) NOT NULL, postcode CHAR(4) NOT NULL,
        email VARCHAR(100) NOT NULL, phone VARCHAR(12) NOT NULL,
        skill_html5 TINYINT(1) DEFAULT 0, skill_css3 TINYINT(1) DEFAULT 0,
        skill_accessibility TINYINT(1) DEFAULT 0, skill_git TINYINT(1) DEFAULT 0,
        skill_teamwork TINYINT(1) DEFAULT 0, other_skills TEXT,
        status ENUM('New','Current','Final') DEFAULT 'New',
        submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

    // Innovation: block duplicate applications (same email for the same job)
    $stmt = mysqli_prepare($conn, "SELECT EOInumber FROM eoi WHERE email = ? AND job_ref = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $jobref);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $existing_eoi);
    if (mysqli_stmt_fetch($stmt)) {
        $errors[] = "You have already applied for job $jobref (your EOI number is $existing_eoi).";
    }
    mysqli_stmt_close($stmt);
}

// Errors: go back to the form, showing the errors and keeping the answers
if (!empty($errors)) {
    if ($conn) {
        mysqli_close($conn);
    }
    $_SESSION["eoi_errors"] = $errors;
    $_SESSION["eoi_old"] = [
        "jobref" => $jobref, "firstname" => $firstname, "lastname" => $lastname,
        "dob" => $dob, "gender" => $gender, "street" => $street, "suburb" => $suburb,
        "state" => $state, "postcode" => $postcode, "email" => $email,
        "phone" => $phone, "skills" => $skills, "otherskills" => $otherskills,
    ];
    header("Location: apply.php");
    exit();
}

// Ticked skill = 1, unticked = 0
$html5 = in_array("html5", $skills) ? 1 : 0;
$css3  = in_array("css3", $skills) ? 1 : 0;
$acc   = in_array("accessibility", $skills) ? 1 : 0;
$git   = in_array("git", $skills) ? 1 : 0;
$team  = in_array("teamwork", $skills) ? 1 : 0;

// Prepared statement prevents SQL injection
$stmt = mysqli_prepare($conn, "INSERT INTO eoi (job_ref, first_name, last_name, dob, gender,
    street, suburb, state, postcode, email, phone, skill_html5, skill_css3,
    skill_accessibility, skill_git, skill_teamwork, other_skills)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssssssssssiiiiis", $jobref, $firstname, $lastname, $dob,
    $gender, $street, $suburb, $state, $postcode, $email, $phone,
    $html5, $css3, $acc, $git, $team, $otherskills);

$eoi_number = null;
if (mysqli_stmt_execute($stmt)) {
    $eoi_number = mysqli_insert_id($conn);
}
mysqli_stmt_close($stmt);

// Innovation: when the application arrived (filled in by MySQL)
$submitted = date("j M Y, g:i a");
$stmt = mysqli_prepare($conn, "SELECT submitted_at FROM eoi WHERE EOInumber = ?");
if ($stmt && $eoi_number) {
    mysqli_stmt_bind_param($stmt, "i", $eoi_number);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $submitted_at);
    if (mysqli_stmt_fetch($stmt) && $submitted_at) {
        $submitted = date("j M Y, g:i a", strtotime($submitted_at));
    }
    mysqli_stmt_close($stmt);
}

// Innovation: look up the job title for the summary
$job_title = $jobref;
$stmt = mysqli_prepare($conn, "SELECT title FROM jobs WHERE job_ref = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $jobref);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $title);
    if (mysqli_stmt_fetch($stmt)) {
        $job_title = "$jobref - $title";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);

// Skill names for the summary
$skill_names = ["html5" => "HTML5", "css3" => "CSS3", "accessibility" => "Accessibility",
                "git" => "Git/GitHub", "teamwork" => "Teamwork"];
$skill_list = [];
foreach ($skills as $skill) {
    if (isset($skill_names[$skill])) $skill_list[] = $skill_names[$skill];
}
if ($otherskills != "") $skill_list[] = $otherskills;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Hiba Imran, Group G03">
  <title>Application | Evergreen Energy</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php include "header.inc"; ?>
  <main id="main">
    <?php if ($eoi_number): ?>
      <h1>Thank you, <?php echo $firstname; ?>!</h1>
      <p>Your application has been received. Your EOI number is <strong><?php echo $eoi_number; ?></strong>.
         Please keep it for your records.</p>

      <!-- Innovation: summary so the applicant can check their details -->
      <table class="eoi-summary">
        <caption>Your application summary</caption>
        <tr><th scope="row">Job</th><td><?php echo $job_title; ?></td></tr>
        <tr><th scope="row">Name</th><td><?php echo "$firstname $lastname"; ?></td></tr>
        <tr><th scope="row">Date of birth</th><td><?php echo $dob; ?></td></tr>
        <tr><th scope="row">Address</th><td><?php echo "$street, $suburb $state $postcode"; ?></td></tr>
        <tr><th scope="row">Email</th><td><?php echo $email; ?></td></tr>
        <tr><th scope="row">Phone</th><td><?php echo $phone; ?></td></tr>
        <tr><th scope="row">Skills</th><td><?php echo implode(", ", $skill_list); ?></td></tr>
        <tr><th scope="row">Status</th><td>New</td></tr>
        <tr><th scope="row">Submitted</th><td><?php echo $submitted; ?></td></tr>
      </table>
      <p>Our HR team will contact you at <?php echo $email; ?>.</p>
    <?php else: ?>
      <h1>Something went wrong</h1>
      <p>Sorry, your application could not be saved. Please <a href="apply.php">try again</a>.</p>
    <?php endif; ?>
  </main>
  <?php include "footer.inc"; ?>
</body>
</html>

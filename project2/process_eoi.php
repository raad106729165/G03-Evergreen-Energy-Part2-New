<?php
// process_eoi.php - validates the apply form and saves it in the eoi table.
// Author: Hiba Imran, Group G03
// Part 1 feedback addressed: date of birth validated as dd/mm/yyyy with a regular expression.
// Innovation: errors are listed and the applicant's answers are sent back to the
// form, so nothing has to be typed again; the confirmation shows the EOI number.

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

// Date of birth must be dd/mm/yyyy (regular expression, Part 1 feedback),
// a real calendar date, and give an age between 15 and 80.
$dob_db = "";
if (preg_match("/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/(\d{4})$/", $dob, $d)
        && checkdate((int) $d[2], (int) $d[1], (int) $d[3])) {
    $age = date("Y") - $d[3] - (date("md") < $d[2] . $d[1] ? 1 : 0);
    if ($age < 15 || $age > 80) $errors[] = "You must be between 15 and 80 years old.";
    $dob_db = $d[3] . "-" . $d[2] . "-" . $d[1];   // MySQL DATE format yyyy-mm-dd
} else {
    $errors[] = "Date of birth: use the format dd/mm/yyyy, for example 25/04/1998.";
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

// Errors: go back to the form, showing the errors and keeping the answers
if (!empty($errors)) {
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

// Save to the database if there are no errors
if (empty($errors)) {
    mysqli_report(MYSQLI_REPORT_OFF);   // show our own message instead of crashing
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);
    if (!$conn) {
        $errors[] = "Database connection failed.";
    } else {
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
            status ENUM('New','Current','Final') DEFAULT 'New')");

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
        mysqli_stmt_bind_param($stmt, "sssssssssssiiiiis", $jobref, $firstname, $lastname, $dob_db,
            $gender, $street, $suburb, $state, $postcode, $email, $phone,
            $html5, $css3, $acc, $git, $team, $otherskills);

        if (mysqli_stmt_execute($stmt)) {
            $eoi_number = mysqli_insert_id($conn);
        } else {
            $errors[] = "Your application could not be saved.";
        }
        mysqli_close($conn);
    }
}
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
    <?php if (empty($errors)): ?>
      <h1>Thank you, <?php echo $firstname; ?>!</h1>
      <p>Your application for job <?php echo $jobref; ?> has been received.</p>
      <p>Your EOI number is <strong><?php echo $eoi_number; ?></strong>.</p>
    <?php else: ?>
      <h1>Please fix the following:</h1>
      <ul>
        <?php foreach ($errors as $error) echo "<li>$error</li>"; ?>
      </ul>
      <p><a href="apply.php">Back to the application form</a></p>
    <?php endif; ?>
  </main>
  <?php include "footer.inc"; ?>
</body>
</html>

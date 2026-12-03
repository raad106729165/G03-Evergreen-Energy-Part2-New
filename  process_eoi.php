<?php
/*
 * File:    process_eoi.php
 * Author:  Marwah, Group G03
 * Purpose: Receives the apply.php form, validates and sanitises every field
 *          on the server, creates the eoi table if needed, and saves the
 *          application. Shows the new EOInumber once successfully loaded.
 */
require_once 'functions.inc';

// Block direct URL access 
// Only accept a POST that came from our form (jobref is always sent by the form)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['jobref'])) {
    header('Location: apply.php');
    exit;
}

// CSRF check 
if (!csrf_check()) {
    die('Invalid form submission. Please go back to the application form and try again.');
}

//Read and sanitise every field 
$jobref      = sanitise_input($_POST['jobref']      ?? '');
$firstname   = sanitise_input($_POST['firstname']   ?? '');
$lastname    = sanitise_input($_POST['lastname']    ?? '');
$dob         = sanitise_input($_POST['dob']         ?? '');
$gender      = sanitise_input($_POST['gender']      ?? '');
$street      = sanitise_input($_POST['street']      ?? '');
$suburb      = sanitise_input($_POST['suburb']      ?? '');
$state       = sanitise_input($_POST['state']       ?? '');
$postcode    = sanitise_input($_POST['postcode']    ?? '');
$email       = sanitise_input($_POST['email']       ?? '');
$phone       = sanitise_input($_POST['phone']       ?? '');
$skills      = sanitise_input($_POST['skills']      ?? []);   // array of ticked boxes
$otherskills = sanitise_input($_POST['otherskills'] ?? '');

// Length of a value as the user typed it 
function plain_length($value) {
    return mb_strlen(htmlspecialchars_decode($value, ENT_QUOTES));
}

// Validate (server side only) 
$errors = [];

// Job reference: must be one of our advertised jobs
$valid_jobrefs = ['WD101', 'UX202', 'RE201', 'DA301'];
if ($jobref === '') {
    $errors[] = 'Please select a job reference number.';
} elseif (!in_array($jobref, $valid_jobrefs, true)) {
    $errors[] = 'Please select a valid job reference number.';
}

// First and last name - letters only, max 20
if ($firstname === '') {
    $errors[] = 'Please enter your first name.';
} elseif (!preg_match('/^[A-Za-z]{1,20}$/', $firstname)) {
    $errors[] = 'First name must be letters only, up to 20 characters.';
}
if ($lastname === '') {
    $errors[] = 'Please enter your last name.';
} elseif (!preg_match('/^[A-Za-z]{1,20}$/', $lastname)) {
    $errors[] = 'Last name must be letters only, up to 20 characters.';
}

// Date of birth - a real date (the date picker sends YYYY-MM-DD), age 15 to 80
if ($dob === '') {
    $errors[] = 'Please enter your date of birth.';
} else {
    $dob_date = DateTime::createFromFormat('Y-m-d', $dob);
    if (!$dob_date || $dob_date->format('Y-m-d') !== $dob) {
        $errors[] = 'Date of birth is not a valid date.';
    } else {
        $age = $dob_date->diff(new DateTime('today'))->y;
        if ($dob_date > new DateTime('today') || $age < 15 || $age > 80) {
            $errors[] = 'Applicants must be between 15 and 80 years old.';
        }
    }
}

// Gender - one of the three options
if (!in_array($gender, ['female', 'male', 'undisclosed'], true)) {
    $errors[] = 'Please select a gender option.';
}

// Street and suburb - required, max 40 characters
if ($street === '') {
    $errors[] = 'Please enter your street address.';
} elseif (plain_length($street) > 40) {
    $errors[] = 'Street address must be 40 characters or fewer.';
}
if ($suburb === '') {
    $errors[] = 'Please enter your suburb or town.';
} elseif (plain_length($suburb) > 40) {
    $errors[] = 'Suburb/town must be 40 characters or fewer.';
}

// State: one of the eight states/territories
// Each state maps to the first digit(s) its postcodes can start with
$state_postcodes = [
    'VIC' => ['3', '8'],
    'NSW' => ['1', '2'],
    'QLD' => ['4', '9'],
    'NT'  => ['0'],
    'WA'  => ['6'],
    'SA'  => ['5'],
    'TAS' => ['7'],
    'ACT' => ['0'],
];
if (!array_key_exists($state, $state_postcodes)) {
    $errors[] = 'Please select your state.';
}

// Postcode - exactly 4 digits (0800 to 9999) and must match the state
if ($postcode === '') {
    $errors[] = 'Please enter your postcode.';
} elseif (!preg_match('/^(0[89][0-9]{2}|[1-9][0-9]{3})$/', $postcode)) {
    $errors[] = 'Postcode must be a valid 4-digit Australian postcode (0800 to 9999).';
} elseif (array_key_exists($state, $state_postcodes)
          && !in_array($postcode[0], $state_postcodes[$state], true)) {
    $errors[] = "Postcode $postcode does not match the state $state.";
}

// Email - required, valid format
if ($email === '') {
    $errors[] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

// Phone - 8 to 12 digits, no spaces
if ($phone === '') {
    $errors[] = 'Please enter your phone number.';
} elseif (!preg_match('/^[0-9]{8,12}$/', $phone)) {
    $errors[] = 'Phone number must be 8 to 12 digits with no spaces.';
}

// Skills - one has to be ticked, (only known values)
$valid_skills = ['html5', 'css3', 'accessibility', 'git', 'teamwork'];
if (!is_array($skills) || count($skills) === 0) {
    $errors[] = 'Please tick at least one skill.';
    $skills = [];
} elseif (array_diff($skills, $valid_skills)) {
    $errors[] = 'One or more selected skills are not valid.';
}

// Other skills - optional (as stated on the form)

// If anything failed, this shows the errors and stop 
if (!empty($errors)) {
    $page_title = 'Application Errors | Evergreen Energy';
    $heading    = 'Please fix the following';
} else {
    // Save to the database 
    $conn = db_connect();

    // Create the eoi table if it does not exist yet (
    $create_sql = "CREATE TABLE IF NOT EXISTS eoi (
        EOInumber   INT AUTO_INCREMENT PRIMARY KEY,
        jobref      CHAR(5)      NOT NULL,
        firstname   VARCHAR(20)  NOT NULL,
        lastname    VARCHAR(20)  NOT NULL,
        dob         DATE         NOT NULL,
        gender      VARCHAR(15)  NOT NULL,
        street      VARCHAR(40)  NOT NULL,
        suburb      VARCHAR(40)  NOT NULL,
        state       CHAR(3)      NOT NULL,
        postcode    CHAR(4)      NOT NULL,
        email       VARCHAR(100) NOT NULL,
        phone       VARCHAR(12)  NOT NULL,
        skills      VARCHAR(255) NOT NULL,
        otherskills TEXT,
        status      ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
        created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if (!mysqli_query($conn, $create_sql)) {
        die('<p>Sorry, something went wrong setting up the database.</p>');
    }

    // Store the ticked skills as one comma-separated value, e.g. "html5,css3"
    $skills_list = implode(',', $skills);

    // Prepared statement - user input never goes straight into the SQL (stops SQL injection)
    $sql = "INSERT INTO eoi
            (jobref, firstname, lastname, dob, gender, street, suburb,
             state, postcode, email, phone, skills, otherskills)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssssssssss',
        $jobref, $firstname, $lastname, $dob, $gender, $street, $suburb,
        $state, $postcode, $email, $phone, $skills_list, $otherskills);

    if (mysqli_stmt_execute($stmt)) {
        $eoi_number = mysqli_insert_id($conn);   // auto-generated EOInumber
        $page_title = 'Application Received | Evergreen Energy';
        $heading    = 'Thank you for applying!';
        // New token so the same form can't be submitted twice
        unset($_SESSION['csrf_token']);
    } else {
        $errors[]   = 'Sorry, we could not save your application. Please try again later.';
        $page_title = 'Application Errors | Evergreen Energy';
        $heading    = 'Something went wrong';
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Marwah, Group G03">
  <title><?php echo $page_title; ?></title>
  <link rel="stylesheet" href="styles.css">
</head>

<body class="apply">
    <a href="#main" class="skip-link">Skip to main content</a>

    <?php include 'header.inc'; ?>

  <main id="main">
    <h1><?php echo $heading; ?></h1>

    <?php if (!empty($errors)): ?>
      <section class="form-errors" aria-labelledby="error-heading">
        <h2 id="error-heading">Your application was not submitted</h2>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
          <?php endforeach; ?>
        </ul>
        <p><a href="apply.php">Go back to the application form</a></p>
      </section>
    <?php else: ?>
      <section class="form-success" aria-labelledby="success-heading">
        <h2 id="success-heading">Application received</h2>
        <!-- Values were escaped by sanitise_input(), so they are safe to print -->
        <p>Thank you, <?php echo $firstname; ?>. Your application for job
           <strong><?php echo $jobref; ?></strong> has been received.</p>
        <p>Your Expression of Interest number is:
           <strong><?php echo $eoi_number; ?></strong></p>
        <p>Please keep this number for your records.</p>
        <p><a href="jobs.php">Back to Jobs</a> | <a href="index.php">Home</a></p>
      </section>
    <?php endif; ?>
  </main>

    <?php include 'footer.inc'; ?>
</body>
</html>
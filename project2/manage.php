<?php
// manage.php - page for the HR manager to view and manage EOIs

// functions.inc (made by our group) starts the session and has
// db_connect(), sanitise_input(), e(), require_login(), csrf_token() and csrf_valid()
require_once "functions.inc";

// only let a logged-in manager in; also logs them out after 15 minutes of no activity
require_login();

$conn = db_connect();
if (!$conn) {
    echo "<p>Database connection failure</p>";
    exit();
}

$message = "";   // message to show the manager (plain text, escaped when printed)
$result = null;  // the rows to show in the table

// sort field - only allow these columns
$sort = "EOInumber";
if (isset($_POST["sort"])) {
    if ($_POST["sort"] == "job_ref" || $_POST["sort"] == "first_name" ||
        $_POST["sort"] == "last_name" || $_POST["sort"] == "status") {
        $sort = $_POST["sort"];
    }
}

// CSRF check: every form on this page sends a secret token from the session.
// A form submitted from another website will not have the right token, so it is rejected.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])
    && !csrf_valid($_POST["csrf_token"] ?? "")) {
    $message = "Your session expired or the request was not valid. Please try again.";
}
else if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {
    $action = $_POST["action"];

    // 1. list all EOIs
    if ($action == "all") {
        $result = mysqli_query($conn, "SELECT * FROM eoi ORDER BY $sort");
    }

    // 2. list EOIs by job reference, or 3. delete EOIs by job reference
    if ($action == "list_by_ref" || $action == "delete_by_ref") {
        $ref = trim($_POST["job_ref"] ?? "");

        // a job reference is exactly 5 letters or numbers, e.g. WD101
        if (!preg_match("/^[A-Za-z0-9]{5}$/", $ref)) {
            $message = "Please enter a valid job reference (5 letters or numbers, e.g. WD101)";
        }

        // list all EOIs for one job reference
        //"S" string as data not SQL, SQL injection not possible
        else if ($action == "list_by_ref") {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE job_ref = ? ORDER BY EOInumber");
            $stmt->bind_param("s", $ref);
            $stmt->execute();
            $result = $stmt->get_result();

            if (mysqli_num_rows($result) == 0) {
                $message = "No applications found for job reference $ref";
                $result = null;
            } else {
                $message = "Showing applications for job reference $ref";
            }
        }

        // delete all EOIs for one job reference (only if the confirm box is ticked)
        else if (!isset($_POST["confirm_delete"])) {
            $message = "Please tick the confirm box before deleting applications";
        } else {
            $stmt = $conn->prepare("DELETE FROM eoi WHERE job_ref = ?");
            $stmt->bind_param("s", $ref);
            $stmt->execute();
            $deleted = $stmt->affected_rows;

            if ($deleted == 0) {
                $message = "No applications found for job reference $ref. Nothing was deleted";
            } else {
                $message = "Deleted $deleted application(s) for job reference $ref";
            }
        }
    }

    // 4. list EOIs by first name, last name or both
    if ($action == "name") {
        $first_name = sanitise_input($_POST["first_name"] ?? "");
        $last_name = sanitise_input($_POST["last_name"] ?? "");
        $first_name = mysqli_real_escape_string($conn, $first_name);
        $last_name = mysqli_real_escape_string($conn, $last_name);

        if ($first_name != "" && $last_name != "") {
            $result = mysqli_query($conn, "SELECT * FROM eoi WHERE first_name = '$first_name' AND last_name = '$last_name' ORDER BY $sort");
        } else if ($first_name != "") {
            $result = mysqli_query($conn, "SELECT * FROM eoi WHERE first_name = '$first_name' ORDER BY $sort");
        } else if ($last_name != "") {
            $result = mysqli_query($conn, "SELECT * FROM eoi WHERE last_name = '$last_name' ORDER BY $sort");
        } else {
            $message = "Please enter a first name or last name";
        }
    }

    // 5. change the status of an EOI
    if ($action == "status") {
        $eoi_number = sanitise_input($_POST["eoi_number"] ?? "");
        $status = sanitise_input($_POST["status"] ?? "");

        // ctype_digit only accepts whole numbers like 12 (not 1.5 or 1e3)
        if (!ctype_digit($eoi_number)) {
            $message = "Please enter a valid EOI number";
        } else if ($status != "New" && $status != "Current" && $status != "Final") {
            $message = "Please choose a valid status";
        } else {
            $update_query = "UPDATE eoi SET status = '$status' WHERE EOInumber = $eoi_number";
            mysqli_query($conn, $update_query);
            if (mysqli_affected_rows($conn) > 0) {
                $message = "Status of EOI $eoi_number changed to $status";
            } else {
                $message = "EOI $eoi_number not found or already has that status";
            }
        }
    }
}

// the token printed into every form below
$token = csrf_token();

// same page setup as the other pages in our site
$page_title   = "Manage EOIs";
$body_class   = "manage";
$current_page = "manage";   // not in the nav, so no link is highlighted
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> | Evergreen Energy</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="<?php echo $body_class; ?>">
<?php include "header.inc"; ?>
    <main id="main">
  <h1>Manage EOIs</h1>
  <p>Logged in as <?php echo e($_SESSION["manager"]); ?> | <a href="logout.php">Log out</a></p>

  <?php
  if ($message != "") {
      echo "<p>" . e($message) . "</p>";
  }
  ?>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>List all EOIs</legend>
      <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
      <label for="sort1">Sort by</label>
      <select name="sort" id="sort1">
        <option value="EOInumber">EOI number</option>
        <option value="job_ref">Job reference</option>
        <option value="first_name">First name</option>
        <option value="last_name">Last name</option>
        <option value="status">Status</option>
      </select>
      <input type="hidden" name="action" value="all">
      <input type="submit" value="List all">
    </fieldset>
  </form>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>List EOIs by job reference</legend>
      <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
      <label for="list_ref">Job reference</label>
      <input type="text" name="job_ref" id="list_ref" maxlength="5">
      <input type="hidden" name="action" value="list_by_ref">
      <input type="submit" value="List EOIs">
    </fieldset>
  </form>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>List EOIs by applicant name</legend>
      <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
      <label for="first_name">First name</label>
      <input type="text" name="first_name" id="first_name" maxlength="20">
      <label for="last_name">Last name</label>
      <input type="text" name="last_name" id="last_name" maxlength="20">
      <label for="sort3">Sort by</label>
      <select name="sort" id="sort3">
        <option value="EOInumber">EOI number</option>
        <option value="job_ref">Job reference</option>
        <option value="status">Status</option>
      </select>
      <input type="hidden" name="action" value="name">
      <input type="submit" value="Search">
    </fieldset>
  </form>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>Change EOI status</legend>
      <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
      <label for="eoi_number">EOI number</label>
      <input type="text" name="eoi_number" id="eoi_number">
      <label for="status">New status</label>
      <select name="status" id="status">
        <option value="New">New</option>
        <option value="Current">Current</option>
        <option value="Final">Final</option>
      </select>
      <input type="hidden" name="action" value="status">
      <input type="submit" value="Change status">
    </fieldset>
  </form>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>Delete EOIs by job reference</legend>
      <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
      <label for="delete_ref">Job reference</label>
      <input type="text" name="job_ref" id="delete_ref" maxlength="5">
      <input type="checkbox" name="confirm_delete" id="confirm_delete" value="yes">
      <label for="confirm_delete">I confirm I want to delete all applications for this job reference</label>
      <input type="hidden" name="action" value="delete_by_ref">
      <input type="submit" value="Delete EOIs">
    </fieldset>
  </form>

  <?php
  // show the results in a table
  if ($result) {
      if (mysqli_num_rows($result) == 0) {
          echo "<p>No EOIs found</p>";
      } else {
          echo "<table>";
          echo "<tr>";
          echo "<th>EOI Number</th><th>Job Ref</th><th>First Name</th><th>Last Name</th>";
          echo "<th>Date of Birth</th><th>Gender</th><th>Address</th><th>Email</th>";
          echo "<th>Phone</th><th>Skills</th><th>Other Skills</th><th>Status</th>";
          echo "</tr>";

          while ($row = mysqli_fetch_assoc($result)) {
              // put the ticked skills into one string
              $skills = "";
              if ($row["skill_html5"] == 1) { $skills .= "HTML5 "; }
              if ($row["skill_css3"] == 1) { $skills .= "CSS3 "; }
              if ($row["skill_accessibility"] == 1) { $skills .= "Accessibility "; }
              if ($row["skill_git"] == 1) { $skills .= "Git "; }
              if ($row["skill_teamwork"] == 1) { $skills .= "Teamwork "; }

              $address = $row["street"] . ", " . $row["suburb"] . " " . $row["state"] . " " . $row["postcode"];

              // e() escapes the text so nothing an applicant typed can run as code
              // address and other skills were already escaped by process_eoi.php,
              // so decode them first to avoid showing &amp; instead of &
              echo "<tr>";
              echo "<td>" . e($row["EOInumber"]) . "</td>";
              echo "<td>" . e($row["job_ref"]) . "</td>";
              echo "<td>" . e($row["first_name"]) . "</td>";
              echo "<td>" . e($row["last_name"]) . "</td>";
              echo "<td>" . e($row["dob"]) . "</td>";
              echo "<td>" . e($row["gender"]) . "</td>";
              echo "<td>" . e(htmlspecialchars_decode($address)) . "</td>";
              echo "<td>" . e($row["email"]) . "</td>";
              echo "<td>" . e($row["phone"]) . "</td>";
              echo "<td>" . e(trim($skills)) . "</td>";
              echo "<td>" . e(htmlspecialchars_decode($row["other_skills"] ?? "")) . "</td>";
              echo "<td>" . e($row["status"]) . "</td>";
              echo "</tr>";
          }
          echo "</table>";
      }
  } else if (isset($_POST["action"]) && ($_POST["action"] == "all" || $_POST["action"] == "name")
             && $message == "") {
      echo "<p>Something went wrong with the query</p>";
  }

  mysqli_close($conn);
  ?>
    </main>
<?php include "footer.inc"; ?>
</body>
</html>

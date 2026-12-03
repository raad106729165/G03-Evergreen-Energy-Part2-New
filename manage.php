<?php
// manage.php - page for the HR manager to view and manage EOIs

// functions.inc (made by our group) starts the session and has
// db_connect(), sanitise_input(), e() and require_login()
require_once "functions.inc";

// only let a logged-in manager in; also logs them out after 15 minutes of no activity
require_login();

$conn = db_connect();
if (!$conn) {
    echo "<p>Database connection failure</p>";
    exit();
}

$message = "";   // messages from my forms (plain text)
$msg = "";       // messages from manage_jobref.inc (already contains <p> tags)
$result = null;  // the rows to show in the table

// list by job reference and delete by job reference are done by a teammate's file
include "manage_jobref.inc";

// sort field - only allow these columns
$sort = "EOInumber";
if (isset($_POST["sort"])) {
    if ($_POST["sort"] == "job_ref" || $_POST["sort"] == "first_name" ||
        $_POST["sort"] == "last_name" || $_POST["sort"] == "status") {
        $sort = $_POST["sort"];
    }
}

if (isset($_POST["action"])) {
    $action = $_POST["action"];

    // 1. list all EOIs
    if ($action == "all") {
        $result = mysqli_query($conn, "SELECT * FROM eoi ORDER BY $sort");
    }

    // 2. list EOIs by first name, last name or both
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

    // 3. change the status of an EOI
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

// same page setup as the other pages in our site
$page_title   = "Manage EOIs";
$body_class   = "manage";
$current_page = "manage";   // not in the nav, so no link is highlighted
include "header.inc";
include "nav.inc";
?>
    <main id="main">
  <h1>Manage EOIs</h1>
  <p>Logged in as <?php echo e($_SESSION["manager"]); ?> | <a href="logout.php">Log out</a></p>

  <?php
  if ($message != "") {
      echo "<p>" . e($message) . "</p>";
  }
  if ($msg != "") {
      echo $msg;   // already safe: the teammate's file escapes the job reference
  }
  ?>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>List all EOIs</legend>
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

  <?php jobref_forms(); ?>

  <form method="post" action="manage.php">
    <fieldset>
      <legend>List EOIs by applicant name</legend>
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

  <?php
  // show the results in a table (from my forms or from manage_jobref.inc)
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
  } else if (isset($_POST["action"]) && $_POST["action"] == "all") {
      echo "<p>Something went wrong with the query</p>";
  }

  mysqli_close($conn);
  ?>
    </main>
<?php include "footer.inc"; ?>

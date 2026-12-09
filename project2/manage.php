<?php
// manage.php - page for the HR manager to view and manage EOIs
// Innovation: colour-coded status badges, sort dropdowns that remember the
// last choice, a confirm tick box before deleting, CSRF tokens on every form,
// and partial (LIKE) name search with prepared statements throughout.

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

$message = "";          // message to show the manager (plain text, escaped when printed)
$message_type = "error"; // "error" (red box) or "success" (green box)
$result = null;         // the rows to show in the table

// sort field - only allow these columns.
// Column names can't be sent as ? in a prepared statement, so instead
// $sort can only ever be one of these fixed words (never what the user typed).
// That keeps the ORDER BY part safe from SQL injection.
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
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE job_ref = ? ORDER BY $sort");
            $stmt->bind_param("s", $ref);
            $stmt->execute();
            $result = $stmt->get_result();

            if (mysqli_num_rows($result) == 0) {
                $message = "No applications found for job reference $ref";
                $result = null;
            } else {
                $message = "Showing applications for job reference $ref";
                $message_type = "success";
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
                $message_type = "success";
            }
        }
    }

    // 4. list EOIs by first name, last name or both
    if ($action == "name") {
        $first_name = sanitise_input($_POST["first_name"] ?? "");
        $last_name = sanitise_input($_POST["last_name"] ?? "");
        // partial match with LIKE, so "Tes" also finds "Tesla".
        // % and _ are wildcards in LIKE, so escape them (and \) first;
        // otherwise typing "%" would match every applicant.
        $first_like = "%" . addcslashes($first_name, "\\%_") . "%";
        $last_like = "%" . addcslashes($last_name, "\\%_") . "%";

        // prepared statements: the names are sent separately as data ("s" = string),
        // so whatever the user types can never be run as SQL
        $stmt = null;
        if ($first_name != "" && $last_name != "") {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE first_name LIKE ? AND last_name LIKE ? ORDER BY $sort");
            $stmt->bind_param("ss", $first_like, $last_like);
        } else if ($first_name != "") {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE first_name LIKE ? ORDER BY $sort");
            $stmt->bind_param("s", $first_like);
        } else if ($last_name != "") {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE last_name LIKE ? ORDER BY $sort");
            $stmt->bind_param("s", $last_like);
        } else {
            $message = "Please enter a first name or last name";
        }

        if ($stmt) {
            $stmt->execute();
            $result = $stmt->get_result();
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
            // prepared statement: "s" = status is a string, "i" = EOI number is an integer
            $eoi_id = (int) $eoi_number;
            $stmt = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
            $stmt->bind_param("si", $status, $eoi_id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $message = "Status of EOI $eoi_number changed to $status";
                $message_type = "success";
            } else {
                $message = "EOI $eoi_number not found or already has that status";
            }
        }
    }
}

// the token printed into every form below
$token = csrf_token();

// header.inc uses this to highlight the current page in the nav.
// Same variable name as index.php and login.php; manage.php is not
// in the nav, so it is empty and no link is highlighted.
$current_page = "";

// prints the <option> tags for a sort dropdown and marks the one
// that was just used as "selected", so the dropdown shows the real sort
function sort_options($options, $current) {
    foreach ($options as $value => $label) {
        $selected = ($value == $current) ? " selected" : "";
        echo "<option value=\"" . e($value) . "\"" . $selected . ">" . e($label) . "</option>\n";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HR manager page for viewing and managing expressions of interest (EOIs).">
    <meta name="author" content="Group G03, Redha Waseem">
    <title>Manage EOIs | Evergreen Energy</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/manage-styles.css">
</head>
<body class="manage">
    <a href="#main" class="skip-link">Skip to main content</a>
<?php include "header.inc"; ?>

<main id="main">
  <h1>Manage EOIs</h1>
  <p>Logged in as <?php echo e($_SESSION["manager"]); ?> | <a href="logout.php">Log out</a></p>

  <?php
  if ($message != "") {
      echo "<p class=\"" . $message_type . "\">" . e($message) . "</p>";
  }
  ?>

  <div class="manage-forms">

  <form method="post" action="manage.php">
    <fieldset>
      <legend>List all EOIs</legend>
      <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
      <label for="sort1">Sort by</label>
      <select name="sort" id="sort1">
        <?php
        sort_options([
            "EOInumber"  => "EOI number",
            "job_ref"    => "Job reference",
            "first_name" => "First name",
            "last_name"  => "Last name",
            "status"     => "Status"
        ], $sort);
        ?>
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
      <label for="sort2">Sort by</label>
      <select name="sort" id="sort2">
        <?php
        sort_options([
            "EOInumber"  => "EOI number",
            "first_name" => "First name",
            "last_name"  => "Last name",
            "status"     => "Status"
        ], $sort);
        ?>
      </select>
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
        <?php
        sort_options([
            "EOInumber" => "EOI number",
            "job_ref"   => "Job reference",
            "status"    => "Status"
        ], $sort);
        ?>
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
      <input type="number" name="eoi_number" id="eoi_number" min="1">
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
      <input type="submit" value="Delete EOIs" class="danger">
    </fieldset>
  </form>

  </div>

  <?php
  // show the results in a table
  if ($result) {
      if (mysqli_num_rows($result) == 0) {
          echo "<p class=\"error\">No EOIs found</p>";
      } else {
          echo "<div class=\"table-wrap\">";
          echo "<table>";
          echo "<caption>Expressions of interest</caption>";
          echo "<thead><tr>";
          echo "<th scope=\"col\">EOI Number</th><th scope=\"col\">Job Ref</th><th scope=\"col\">First Name</th><th scope=\"col\">Last Name</th>";
          echo "<th scope=\"col\">Date of Birth</th><th scope=\"col\">Gender</th><th scope=\"col\">Address</th><th scope=\"col\">Email</th>";
          echo "<th scope=\"col\">Phone</th><th scope=\"col\">Skills</th><th scope=\"col\">Other Skills</th><th scope=\"col\">Status</th>";
          echo "</tr></thead>";
          echo "<tbody>";

          while ($row = mysqli_fetch_assoc($result)) {
              // put the ticked skills into one string
              $skills = "";
              if ($row["skill_html5"] == 1) { $skills .= "HTML5 "; }
              if ($row["skill_css3"] == 1) { $skills .= "CSS3 "; }
              if ($row["skill_accessibility"] == 1) { $skills .= "Accessibility "; }
              if ($row["skill_git"] == 1) { $skills .= "Git "; }
              if ($row["skill_teamwork"] == 1) { $skills .= "Teamwork "; }

              $address = $row["street"] . ", " . $row["suburb"] . " " . $row["state"] . " " . $row["postcode"];

              // status badge class, e.g. status-new (only the 3 allowed values get a colour)
              $status_class = "status status-" . strtolower($row["status"]);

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
              echo "<td><span class=\"" . e($status_class) . "\">" . e($row["status"]) . "</span></td>";
              echo "</tr>";
          }
          echo "</tbody>";
          echo "</table>";
          echo "</div>";
      }
  } else if (isset($_POST["action"]) && ($_POST["action"] == "all" || $_POST["action"] == "name")
             && $message == "") {
      echo "<p class=\"error\">Something went wrong with the query</p>";
  }

  mysqli_close($conn);
  ?>
</main>

<?php include "footer.inc"; ?>
</body>
</html>
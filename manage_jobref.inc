<?php
// Manager queries by job reference (used in manage.php)
// In manage.php, include this file inside the part where $conn is connected:
//     include "manage_jobref.inc";
// It sets $msg and $result, and jobref_forms() prints the two forms.

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {

    $ref = "";
    if (isset($_POST["job_ref"])) {
        $ref = trim($_POST["job_ref"]);
    }

    // a job reference is exactly 5 letters or numbers, e.g. WD101
    if (!preg_match("/^[A-Za-z0-9]{5}$/", $ref)) {
        $msg = "<p>Please enter a valid job reference (5 letters or numbers, e.g. WD101).</p>";
    }

    // List all EOIs for one job reference
    else if ($_POST["action"] == "list_by_ref") {
        $stmt = $conn->prepare("SELECT * FROM eoi WHERE job_ref = ? ORDER BY EOInumber");
        $stmt->bind_param("s", $ref);
        $stmt->execute();
        $result = $stmt->get_result();

        if (mysqli_num_rows($result) == 0) {
            $msg = "<p>No applications found for job reference " . htmlspecialchars($ref) . ".</p>";
            $result = null;
        } else {
            $msg = "<p>Showing applications for job reference " . htmlspecialchars($ref) . ".</p>";
        }
    }

    // Delete all EOIs for one job reference (only if the confirm box is ticked)
    else if ($_POST["action"] == "delete_by_ref") {
        if (!isset($_POST["confirm_delete"])) {
            $msg = "<p>Please tick the confirm box before deleting applications.</p>";
        } else {
            $stmt = $conn->prepare("DELETE FROM eoi WHERE job_ref = ?");
            $stmt->bind_param("s", $ref);
            $stmt->execute();
            $deleted = $stmt->affected_rows;

            if ($deleted == 0) {
                $msg = "<p>No applications found for job reference " . htmlspecialchars($ref) . ". Nothing was deleted.</p>";
            } else {
                $msg = "<p>Deleted " . $deleted . " application(s) for job reference " . htmlspecialchars($ref) . ".</p>";
            }
        }
    }
}

// Prints the manager forms for job reference queries
function jobref_forms()
{
?>
    <section class="manage-jobref">
        <h2>Applications by Job Reference</h2>

        <form method="post" action="manage.php">
            <input type="hidden" name="action" value="list_by_ref">
            <label for="list_ref">Job reference:</label>
            <input type="text" id="list_ref" name="job_ref">
            <input type="submit" value="List EOIs">
        </form>

        <form method="post" action="manage.php">
            <input type="hidden" name="action" value="delete_by_ref">
            <label for="delete_ref">Job reference:</label>
            <input type="text" id="delete_ref" name="job_ref">
            <input type="checkbox" id="confirm_delete" name="confirm_delete" value="yes">
            <label for="confirm_delete">I confirm I want to delete all applications for this job reference</label>
            <input type="submit" value="Delete EOIs">
        </form>
    </section>
<?php
}
?>

<?php
// Manager queries by job reference (used in manage.php)
// In manage.php, after connecting:  include "manage_jobref.inc";
// Then call jobref_handle($conn, $msg) to run the query
// and jobref_forms() where the forms should appear.

// Checks that a job reference is exactly 5 letters or numbers
function valid_job_ref($ref)
{
    return preg_match("/^[A-Za-z0-9]{5}$/", $ref) === 1;
}

// Runs the query the manager asked for.
// Returns the result set for listing, or null if there is nothing to list.
function jobref_handle($conn, &$msg)
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["action"])) {
        return null;
    }

    $ref = isset($_POST["job_ref"]) ? strtoupper(trim($_POST["job_ref"])) : "";

    if (!valid_job_ref($ref)) {
        $msg = "<p>Please enter a valid job reference (5 letters or numbers, e.g. WD101).</p>";
        return null;
    }

    // List all EOIs for one job reference
    if ($_POST["action"] === "list_by_ref") {
        $stmt = mysqli_prepare($conn, "SELECT * FROM eoi WHERE job_ref = ? ORDER BY EOInumber");
        mysqli_stmt_bind_param($stmt, "s", $ref);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 0) {
            $msg = "<p>No applications found for job reference " . htmlspecialchars($ref) . ".</p>";
            return null;
        }
        $msg = "<p>Showing applications for job reference " . htmlspecialchars($ref) . ".</p>";
        return $result;
    }

    return null;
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
    </section>
<?php
}
?>

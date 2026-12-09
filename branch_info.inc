<?php
// branches_table.inc - prints the branch rows from the branches table.
// By Marwah, Group G03. Used inside the <tbody> on index.php.
require_once 'functions.inc';

$conn = db_connect();
if (!$conn) {
    echo '<tr><td colspan="3">Branch details are unavailable right now.</td></tr>';
} else {
    $result = mysqli_query($conn, "SELECT branch_name, email, phone FROM branches ORDER BY branch_id");
    while ($row = mysqli_fetch_assoc($result)) {
        $tel = str_replace(' ', '', $row['phone']);
        echo '<tr>';
        echo '<th scope="row">' . htmlspecialchars($row['branch_name']) . '</th>';
        echo '<td><a href="mailto:' . htmlspecialchars($row['email']) . '">' . htmlspecialchars($row['email']) . '</a></td>';
        echo '<td><a href="tel:' . htmlspecialchars($tel) . '">' . htmlspecialchars($row['phone']) . '</a></td>';
        echo '</tr>';
    }
    mysqli_close($conn);
}

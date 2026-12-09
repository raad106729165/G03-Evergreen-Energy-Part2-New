<?php
// members_table.inc - prints the member rows from the members table.
// By Marwah Nasir, Group G03. Used inside the <tbody> on about.php.
require_once 'functions.inc';

$conn = db_connect();
if (!$conn) {
    echo '<tr><td colspan="5">Member details are unavailable right now.</td></tr>';
} else {
    $result = mysqli_query($conn, "SELECT full_name, student_id, team_role, contribution, main_file FROM members ORDER BY member_id");
    while ($row = mysqli_fetch_assoc($result)) {
        // INLINE CSS: a style attribute that bolds the team leader's row
        $style = ($row['team_role'] === 'Team leader') ? ' style="font-weight: bold;"' : '';

        // Show each file name in its own <code> tag, e.g. header.inc, footer.inc
        $files = array_map(function ($f) { return '<code>' . htmlspecialchars(trim($f)) . '</code>'; },
                           explode(',', $row['main_file']));

        echo '<tr' . $style . '>';
        echo '<th>' . htmlspecialchars($row['full_name']) . '</th>';
        echo '<td><span class="student-id">' . htmlspecialchars($row['student_id']) . '</span></td>';
        echo '<td>' . htmlspecialchars($row['team_role']) . '</td>';
        echo '<td>' . htmlspecialchars($row['contribution']) . '</td>';
        echo '<td>' . implode(', ', $files) . '</td>';
        echo '</tr>';
    }
    mysqli_close($conn);
}

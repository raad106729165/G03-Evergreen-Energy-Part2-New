<?php
// functions.inc - acts as a shared helper functions
require_once __DIR__ . '/settings.php';   // loads $host, $user, $pwd, $sql_db

// Start a session if one isn't running yet (CSRF tokens and login need it)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection 
function db_connect() {
    global $host, $user, $pwd, $sql_db;
    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
    if (!$conn) {
        // Don't show visitors the raw database error
        die("<p>Sorry, we can't connect to the database right now.</p>");
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

// Input cleaning 
function sanitise_input($data) {
    if (is_array($data)) {
        return array_map('sanitise_input', $data);  // clean each item
    }
    $data = trim($data);              // remove spaces at the start and end
    $data = stripslashes($data);      // remove backslashes
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8'); // escape < > " '
    return $data;
}

// CSRF protection 
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // random secret
    }
    return $_SESSION['csrf_token'];
}

// Print this inside every <form method="post">
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Call this at the top of the page that receives the form
function csrf_check() {
    $sent = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token'])
        && is_string($sent)
        && hash_equals($_SESSION['csrf_token'], $sent);
}
?>
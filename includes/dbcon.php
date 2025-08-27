<?php
// Database connection helper
// Adjust credentials to match your local MySQL/MariaDB setup
$DB_HOST = '127.0.0.1'; // Try TCP first
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'test';
$DB_PORT = 3307; // XAMPP's MySQL often runs on 3307

// Attempt connection (127.0.0.1), then fallback to 'localhost'
$con = @mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
if (!$con) {
	$con = @mysqli_connect('localhost', $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
}

// Optional: set charset
if ($con) {
	@mysqli_set_charset($con, 'utf8mb4');
} else {
	// Log the detailed error for local debugging (won't print to the browser)
	error_log('MySQL connect error: ' . mysqli_connect_error());
}
?>
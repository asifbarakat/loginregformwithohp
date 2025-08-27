<?php
// Quick DB connectivity test. Delete after debugging.
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/dbcon.php';

header('Content-Type: text/plain');

if (!$con) {
    echo "DB connect FAILED\n";
    echo mysqli_connect_error();
    exit(1);
}

// Show server version and current DB
$info = mysqli_get_server_info($con);
$res = mysqli_query($con, 'SELECT DATABASE() AS db');
$row = $res ? mysqli_fetch_assoc($res) : ['db' => null];

echo "DB connect OK\n";
echo "Server: {$info}\n";
echo "Database: {$row['db']}\n";

// Optional: check if table exists
$check = mysqli_query($con, "SHOW TABLES LIKE 'user_table'");
if ($check && mysqli_num_rows($check) === 1) {
    echo "Table user_table: FOUND\n";
} else {
    echo "Table user_table: NOT FOUND\n";
}

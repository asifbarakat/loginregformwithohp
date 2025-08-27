<?php
session_start();
include(__DIR__ . '/dbcon.php');

$token = $_GET['token'] ?? '';

if ($token === '') {
	$_SESSION['status'] = 'Invalid verification link.';
	header('Location: register.php');
	exit;
}

$safeToken = mysqli_real_escape_string($con, $token);

// Example: mark user as verified if token matches and not yet verified
$select = "SELECT id, email FROM user_table WHERE verify_token = '$safeToken' LIMIT 1";
$res = mysqli_query($con, $select);

if ($res && mysqli_num_rows($res) === 1) {
	$row = mysqli_fetch_assoc($res);
	$userId = (int)$row['id'];
	$update = "UPDATE user_table SET verify_token = NULL, email_verified_at = NOW() WHERE id = $userId";
	mysqli_query($con, $update);
	$_SESSION['status'] = 'Email verified successfully. You can log in now.';
	header('Location: login.php');
	exit;
} else {
	$_SESSION['status'] = 'This verification link is invalid or already used.';
	header('Location: register.php');
	exit;
}
?>

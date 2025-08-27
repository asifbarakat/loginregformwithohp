<?php
// TEMP: show errors during debugging (remove in production)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
include(__DIR__ . '/dbcon.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Composer autoload (installed in project root)
$__autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($__autoloadPath)) {
    $_SESSION['status'] = 'Server setup error: composer autoload not found.';
    header('Location: register.php');
    exit;
}
require $__autoloadPath;

// SMTP configuration – fill these with your actual provider/account details
$MAIL_CONFIG = [
    // Examples: 'smtp.gmail.com', 'smtp.office365.com', 'smtp.mail.yahoo.com', your hosting SMTP
    'host' => 'smtp.yourprovider.com',
    // Use the exact email/username for the mailbox you send from
    'username' => 'you@example.com',
    // Use an app password if your provider requires it
    'password' => 'your-app-password',
    // STARTTLS on 587 is common. For implicit TLS use 465 + PHPMailer::ENCRYPTION_SMTPS
    'port' => 587,
    'secure' => PHPMailer::ENCRYPTION_STARTTLS,
    // The From address should usually match the authenticated account
    'from' => 'you@example.com',
    'from_name' => 'Your Name',
    // Set to true to see SMTP conversation in the output (for debugging only)
    'debug' => false,
];

function sendemail(string $name, string $email, string $verify_token, array $config): bool {
     // Build an absolute verify URL based on current host
     $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
     $scheme = $isHttps ? 'https://' : 'http://';
     $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
     $verifyUrl = $scheme . $host . '/login_reg/includes/verify-email.php?token=' . urlencode($verify_token);

     $subject = 'Email Verification';
     $message = "Hi $name, please verify your email by clicking the link: $verifyUrl";

    $mail = new PHPMailer(true);
     try {
          // Server settings — update with your SMTP provider
        $mail->isSMTP();
        $mail->SMTPAuth   = true;
        $mail->Host       = $config['host'];
        $mail->Username   = $config['username'];
        $mail->Password   = $config['password'];
        $mail->SMTPSecure = $config['secure'];
        $mail->Port       = $config['port'];
        $mail->SMTPDebug  = $config['debug'] ? SMTP::DEBUG_SERVER : SMTP::DEBUG_OFF;

          // Recipients — set From to the account you authenticate with
        $mail->setFrom($config['from'], $config['from_name']);
          $mail->addAddress($email, $name);

          // Content
          $mail->isHTML(true);
          $mail->Subject = $subject;
          $mail->Body    = nl2br(htmlspecialchars($message));
          $mail->AltBody = $message;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // To inspect the exact failure, temporarily enable 'debug' above or log $mail->ErrorInfo
        return false;
    }
   }

    if(isset($_POST["register_btn"])){

    // Ensure DB connection is valid
    if (!($con instanceof mysqli)) {
        $_SESSION['status'] = 'Database connection failed. Please check dbcon.php and MySQL service.';
        header('Location: register.php');
        exit;
    }

    $name = trim($_POST["username"] ?? '');
    $phone = trim($_POST["phone"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm  = $_POST["confirm"] ?? '';
    $verify_token = md5(rand());

    // Basic email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['status'] = 'Please enter a valid email address.';
        header('Location: register.php');
        exit;
    }

    // Phone: require 7-15 digits after stripping non-digits
    $digitsOnly = preg_replace('/\D+/', '', $phone);
    if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
        $_SESSION['status'] = 'Please enter a valid phone number (7-15 digits).';
        header('Location: register.php');
        exit;
    }

    // Password rules: min 8 chars, at least one lowercase, uppercase, and digit
    $hasLen  = strlen($password) >= 8;
    $hasLow  = preg_match('/[a-z]/', $password);
    $hasUp   = preg_match('/[A-Z]/', $password);
    $hasNum  = preg_match('/\d/', $password);
    if (!($hasLen && $hasLow && $hasUp && $hasNum)) {
        $_SESSION['status'] = 'Password must be at least 8 characters and include upper, lower, and a number.';
        header('Location: register.php');
        exit;
    }

    // Confirm password match
    if ($password !== $confirm) {
        $_SESSION['status'] = 'Passwords do not match.';
        header('Location: register.php');
        exit;
    }

    // Ensure DB connection exists
    if (!$con) {
        $_SESSION['status'] = 'Database connection failed. Please check dbcon.php and MySQL service.';
        header('Location: register.php');
        exit;
    }

    // Check if email already exists (using the same table as the INSERT below)
    // Check existing email using prepared statement
    $checkStmt = $con->prepare('SELECT email FROM user_table WHERE email = ? LIMIT 1');
    if ($checkStmt === false) {
        $_SESSION['status'] = 'Server error. Please try again later.';
        header('Location: register.php');
        exit;
    }
    $checkStmt->bind_param('s', $email);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        $_SESSION['status'] = "Email already exists. Please use a different email.";
        header("Location: register.php");
        exit;
    } else {
        // Hash password before storing
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insertStmt = $con->prepare('INSERT INTO user_table (username, phone, email, password, verify_token) VALUES (?,?,?,?,?)');
        if ($insertStmt === false) {
            $_SESSION['status'] = 'Server error. Please try again later.';
            header('Location: register.php');
            exit;
        }
        $insertStmt->bind_param('sssss', $name, $phone, $email, $hashed, $verify_token);
        $ok = $insertStmt->execute();

        if($ok) {
            $sent = sendemail($name, $email, $verify_token, $MAIL_CONFIG);
            $_SESSION["status"] = $sent
                ? "Registration successful! Please verify your email address."
                : "Registered, but email failed to send. Check mail settings.";
            header("Location: register.php");
            exit;
        }
        else {
            $_SESSION["status"] = "Registration failed. Please try again.";
            header("Location: register.php");
            exit;
        }
    }
   }
?>
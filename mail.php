<?php
// TaskApp/mail.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer (Plugins is inside TaskApp)
require __DIR__ . '/Plugins/PHPMailer/vendor/autoload.php';

// If accessed via browser GET, show the form:
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<form method="post">
            Name: <input type="text" name="name" required><br>
            Email: <input type="email" name="email" required><br>
            <input type="submit" value="Send Welcome Email">
          </form>';
    exit;
}

// Handle form submission:
$name = trim($_POST['name']);
$email = trim($_POST['email']);

// Validate email:
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.";
    exit;
}

// Send email:
$mail = new PHPMailer(true);

try {
    // Server settings:
    $mail->SMTPDebug = SMTP::DEBUG_OFF; // or DEBUG_SERVER for verbose
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';    // SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = 'eunice.mungai@strathmore.edu';   // your SMTP username
    $mail->Password   = 'yhow oqda icvy sxay';      // your SMTP app password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    // Recipients:
    $mail->setFrom('koshiithebrand@gmail.com', 'TaskApp');
    $mail->addAddress($email, $name);

    // Content:
    $mail->isHTML(true);
    $mail->Subject = "Welcome to TaskApp, $name";
    $mail->Body    = "Hello <b>$name</b>, welcome to our application!";
    $mail->AltBody = "Hello $name, welcome to our application!";

    $mail->send();
    echo "Welcome email sent to $email";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

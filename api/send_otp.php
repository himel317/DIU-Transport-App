<?php
include "config.php";

// 🔥 PHPMailer path FIX (IMPORTANT)
require __DIR__ . '/../phpmailer/src/PHPMailer.php';
require __DIR__ . '/../phpmailer/src/SMTP.php';
require __DIR__ . '/../phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = $_POST['email'] ?? "";

// 🔒 sanitize
$email = trim($email);
$email = mysqli_real_escape_string($conn, $email);

// ❌ empty check
if(empty($email)){
    echo "Enter email ❌";
    exit();
}

// ❌ only DIU email
if(!str_ends_with($email, "@diu.edu.bd")){
    echo "Use DIU email ❌";
    exit();
}

// 🔥 check registered user
$check = mysqli_query($conn, "SELECT id, name FROM users WHERE email='$email' LIMIT 1");

if(mysqli_num_rows($check) == 0){
    echo "Email not registered ❌";
    exit();
}

$user = mysqli_fetch_assoc($check);
$name = $user['name'] ?? "Student";

// 🔥 OTP generate (secure)
$otp = random_int(100000, 999999);
$expire = time() + 300; // 5 min

// 🔥 save OTP
mysqli_query($conn, "
    UPDATE users 
    SET otp='$otp', otp_expire='$expire', otp_verified=0 
    WHERE email='$email'
");

// 🔥 MAIL START
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    // 🔥 CHANGE THIS (YOUR GMAIL)
    $mail->Username   = 'ytc22aug2022@gmail.com';
    $mail->Password   = 'dlivccprijldplxm';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // 🔥 FROM
    $mail->setFrom('yourmail@gmail.com', 'DIU Transport System');

    // 🔥 TO
    $mail->addAddress($email, $name);

    $mail->isHTML(true);
    $mail->Subject = '🔐 DIU Transport Password Reset OTP';

    // 🔥 PRO EMAIL TEMPLATE
    $mail->Body = "
    <div style='font-family:Segoe UI; max-width:500px; margin:auto; padding:25px; border-radius:12px; background:#f4f6f9; border:1px solid #ddd'>
        
        <h2 style='color:#2e7d32; margin-bottom:10px;'>🚍 DIU Transport System</h2>

        <p style='font-size:15px;'>Hello <b>$name</b>,</p>

        <p>You requested to reset your password.</p>

        <p>Your OTP code is:</p>

        <div style='text-align:center; margin:20px 0;'>
            <span style='font-size:32px; font-weight:bold; color:#2e7d32; letter-spacing:5px;'>$otp</span>
        </div>

        <p>This OTP will expire in <b>5 minutes</b>.</p>

        <hr>

        <p style='font-size:12px; color:#777'>
        ⚠️ Do not share this code with anyone.<br>
        If you did not request this, please ignore this email.
        </p>

    </div>
    ";

    // 🔥 SEND
    $mail->send();

    echo "OTP sent to your DIU email 📧";

} catch (Exception $e) {
    echo "Email send failed ❌";
}
?>
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {

    $name  = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    /* SMTP SETTINGS */

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    /* YOUR GMAIL */
    $mail->Username   = 'anshuvermag840@gmail.com';

    /* GMAIL APP PASSWORD */
    $mail->Password   = 'YOUR_APP_PASSWORD';

    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    /* SENDER */
    $mail->setFrom('anshuvermag840@gmail.com', 'Clinic Website');

    /* =========================
       SEND TO ADMIN EMAILS
    ========================== */

    $mail->addAddress('anshuvermag840@gmail.com');
    $mail->addAddress('harshvermagg68@gmail.com');

    $mail->isHTML(true);

    $mail->Subject = 'New Consultation Form Submission';

    $mail->Body = "
    <h2>New Form Submission</h2>

    <p><strong>Name:</strong> $name</p>

    <p><strong>Phone:</strong> $phone</p>

    <p><strong>Email:</strong> $email</p>
    ";

    $mail->send();

    /* =========================
       CLIENT EMAIL
    ========================== */

    $mail->clearAddresses();

    $mail->addAddress($email);

    $mail->Subject = 'Thank You For Contacting Us';

    $mail->Body = "
    <h2>Thank You, $name</h2>

    <p>Your form has been submitted successfully.</p>

    <h3>Your Submitted Details:</h3>

    <p><strong>Name:</strong> $name</p>

    <p><strong>Phone:</strong> $phone</p>

    <p><strong>Email:</strong> $email</p>

    <p>Our team will contact you shortly.</p>
    ";

    $mail->send();

    /* REDIRECT */

    header("Location: thankyou.html");
    exit();

} catch (Exception $e) {

    echo "Mailer Error: {$mail->ErrorInfo}";

}

?>
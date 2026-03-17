<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/OAuth.php';
require 'PHPMailer/src/OAuthTokenProvider.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.zoho.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info@pgnepal.com';
        $mail->Password = 'Pgnepal@25';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // use PHPMailer::ENCRYPTION_SMTPS for 'ssl'
        $mail->Port = 465;

        // Recipients
        // $mail->setFrom($email, $name); // Ensure the 'setFrom' address is valid
        // $mail->addAddress('pc@pgnepal.com'); // Replace with the recipient's email address

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Contact Form Message';
        $mail->Body = "
        <html>
        <head>
            <title>Contact Form Message</title>
        </head>
        <body>
            <h2>Pokhara Construction cleaning and Hospitality Form Message!</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Message:</strong></p>
            <p>$message</p>
        </body>
        </html>
        ";

        $mail->send();
        echo "Thank you! Your message has been sent.";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>

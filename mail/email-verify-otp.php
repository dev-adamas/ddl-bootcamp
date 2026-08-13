<?php
ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . "/../vendor/autoload.php";

$mail = new PHPMailer(true);

$mail->SMTPDebug = 0; // Enable verbose debug output
$mail->isSMTP(); // Set mailer to use SMTP
$mail->Host = "smtp.gmail.com"; // Specify main and backup SMTP servers
$mail->SMTPAuth = true; // Enable SMTP authentication
$mail->Username = "andresmart695@gmail.com"; // SMTP username
$mail->Password = "aufu xmre dnau nkba"; // SMTP password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption, `ssl` also accepted
$mail->Port = 587; // TCP port to connect to

$mail->setFrom("andresmart695@gmail.com", "DDL BootCamp");
$mail->isHTML(true); // Set email format to HTML


function sendVerificationEmail($email, $otp, $name) {
    global $mail;

    try {
        $mail->Subject = "Email Verification OTP";
        $mail->addAddress($email);
        $mail->Body = 
        '<div style="font-family: Arial, sans-serif; font-size: 1.3rem; color: #333;">
        <h1 style="color: #ffffff; border-bottom: 2px solid darkorchid; text-align: center; padding: 2rem 0rem; background-color: #007bff;">DDL<span style="color: orange;">&lt;/&gt;</span>BootCamp</h1>
            <h2 style="color: #007BFF; text-align: center;">Email Verification</h2>
            <p>Dear <strong>' . (htmlspecialchars($name)) . '</strong>,</p>
            <p>Thank you for registering with us. Please use the following One-Time Password (OTP) to verify your email address:</p>
            <h3 style="color: #28A745; font-size: 1.8rem; text-align: center; padding: 1rem 0rem;"> <span style="color: #000; padding: 1rem; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.3rem;">' . (htmlspecialchars($otp ?? 'N/A')) . '</span></h3>
            <p>This OTP is valid for the next 10 minutes. Please do not share this OTP with anyone.</p>
            <p>Best regards,<br>DDL BootCamp Team</p>
            <p style="background-color: #efefef; text-align:center;">
            <p>Visit website at <a style="text-decorated: none;" href="https://ddlbootcamp.gt.tc">www.ddlbootcamp.com</a></p>
            <b>Disclaimer</b>: <span style="font-size: 16px">
            This is System auto-generated email sent to '.(htmlspecialchars($email)).'
             if you did not perform any action, then it means this was a wrong address. Kindly ignore or delete this message.
            </span>
            </p>
            <p style="padding: 1.4rem 0rem; text-align: center; background-color: #007bff; color: #efefef;">
            &copy;DDL&lt;/&gt;BootCamp. All right reserved.
            </p>
            </div>';
        
        $mail->AltBody = "Dear " . (htmlspecialchars($name)) . ",\n\nThank you for registering with us. Please use the following One-Time Password (OTP) to verify your email address:\n\n" . (htmlspecialchars($otp ?? 'N/A')) . "\n\nThis OTP is valid for the next 10 minutes. Please do not share this OTP with anyone.\n\nBest regards,\nDDL BootCamp Team";

        $mail->send();

        return true;
    } catch (Exception $e) {

        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}


?>
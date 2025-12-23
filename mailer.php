<?php
$to = "najamsaqib0880@gmail.com";
$subject = "Test Email";
$message = "This is a test email to check if the mail function is working.";
$headers = "From: haseeb.idevation@gmail.com";

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Email sending failed.";
}
?>

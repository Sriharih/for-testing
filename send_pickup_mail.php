<?php
require 'config.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $name = $_POST['name'];
    $lat = $_POST['lat'];
    $lon = $_POST['lon'];

    $link = "https://www.google.com/maps?q=$lat,$lon";

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 't2970642@gmail.com';
        $mail->Password = 'adxb sbln odjg abpu';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('t2970642@gmail.com', 'Bike Wash Admin');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Pickup Confirmation - Bike Wash";
        $mail->Body = "
            <p>Hello <strong>$name</strong>,</p>
            <p>Our person will soon come to pick up your bike. You can track their location here:</p>
            <p><a href='$link' target='_blank'>View Location on Map</a></p>
            <p>Thank you for using our service!</p>
        ";

        $mail->send();
        echo "success";
    } catch (Exception $e) {
        echo "error";
    }
}
?>

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

function sendMail($to, $patient, $doctor, $time) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'frossty5504@gmail.com';
        $mail->Password = 'inmb zqyp ydvo iebi';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('YOUR_EMAIL@gmail.com', 'Smart Healthcare System');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = "Appointment Confirmed 🏥";

        $mail->Body = "
            <h2>Booking Successful</h2>
            <p><b>Patient:</b> $patient</p>
            <p><b>Doctor:</b> $doctor</p>
            <p><b>Time:</b> $time</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}
?>

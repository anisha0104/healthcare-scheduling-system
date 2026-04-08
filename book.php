<?php
include 'mailer.php';

$patient = $_POST['patient'] ?? '';
$issue   = $_POST['issue'] ?? '';
$time    = $_POST['time'] ?? '';
$email   = $_POST['email'] ?? '';

if (!$patient || !$issue || !$time || !$email) {
    die("<div class='container'><h2 class='error'>All fields required</h2></div>");
}

// -------------------- DOCTORS --------------------
if ($issue == "heart") {
    $doctor = "Dr. Rajesh Sharma (Cardiologist)";
} elseif ($issue == "skin") {
    $doctor = "Dr. Priya Nair (Dermatologist)";
} else {
    $doctor = "Dr. Amit Kulkarni (General Physician)";
}

// save record
file_put_contents("appointments.txt",
"Patient: $patient | Issue: $issue | Doctor: $doctor | Time: $time | Email: $email\n",
FILE_APPEND);

// send email
sendMail($email, $patient, $doctor, $time);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Status</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #e3f2fd, #ffffff);
            margin: 0;
        }

        .card {
            width: 450px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            text-align: center;
        }

        h2 {
            color: #28a745;
        }

        .info {
            text-align: left;
            margin-top: 20px;
            font-size: 16px;
        }

        .info p {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .btn {
            margin-top: 20px;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            background: linear-gradient(to right, #007BFF, #00c6ff);
            color: white;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .success {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="card">

    <h2>✅ Appointment Confirmed</h2>
    <p class="success">Your booking is successful!</p>

    <div class="info">
        <p><b>Patient:</b> <?php echo $patient; ?></p>
        <p><b>Issue:</b> <?php echo ucfirst($issue); ?></p>
        <p><b>Doctor:</b> <?php echo $doctor; ?></p>
        <p><b>Time:</b> <?php echo $time; ?></p>
        <p><b>Email:</b> <?php echo $email; ?></p>
    </div>

    <a href="index.php">
        <button class="btn">🏠 Back to Home</button>
    </a>

</div>

</body>
</html>

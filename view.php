<?php
include 'config.php';
include 'header.php';
?>

<div class="navbar">
    📊 Appointments Dashboard
</div>

<div style="padding:30px;">

<h2 style="text-align:center;">All Appointments</h2>

<table style="width:100%;border-collapse:collapse;margin-top:20px;">

<tr style="background:#007BFF;color:white;">
    <th style="padding:10px;">ID</th>
    <th style="padding:10px;">Doctor</th>
    <th style="padding:10px;">Time</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM appointments");

if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){
        echo "<tr style='text-align:center;background:#f9f9f9;'>
            <td style='padding:10px;'>".$row['id']."</td>
            <td style='padding:10px;font-weight:bold;color:#007BFF;'>".$row['doctor_id']."</td>
            <td style='padding:10px;'>".$row['appointment_time']."</td>
        </tr>";
    }

} else {
    echo "<tr>
        <td colspan='3' style='text-align:center;padding:20px;'>No Appointments Found</td>
    </tr>";
}
?>

</table>

<br>

<div style="text-align:center;">
    <a href="index.php">
        <button>⬅ Back to Home</button>
    </a>
</div>

</div>

</body>
</html>

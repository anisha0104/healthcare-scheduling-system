<?php include 'header.php'; ?>

<div class="navbar">🩺 Book Appointment</div>

<div class="container">

<h2 style="text-align:center;">Enter Your Details</h2>

<form action="book.php" method="POST">

<input type="text" name="patient" placeholder="Your Name" required>

<input type="email" name="email" placeholder="Enter Your Email" required>

<select name="issue" required>
    <option value="heart">❤️ Heart Issue</option>
    <option value="skin">🧴 Skin Problem</option>
    <option value="general">🤒 General Checkup</option>
</select>

<input type="datetime-local" name="time" required>

<button type="submit">Find Doctor & Book</button>

</form>

</div>

</body>
</html>

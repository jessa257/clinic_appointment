<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Clinic Appointment</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<div class="container">
    <h1>Clinic Appointment Booking</h1>

    <form action="save.php" method="POST" onsubmit="return validateForm()">
        <input type="text" name="name" id="name" placeholder="Full Name">
        <input type="text" name="contact" id="contact" placeholder="Contact Number">
        <input type="date" name="date" id="date">
        <input type="time" name="time" id="time">
        <input type="text" name="concern" placeholder="Health Concern">
        <button type="submit">Book Appointment</button>
    </form>

    <h2>Appointment List</h2>

    <?php
    $sql = "SELECT p.full_name, a.appointment_date, a.appointment_time, a.concern, a.status
            FROM appointments a
            JOIN patients p ON a.patient_id = p.patient_id";

    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        echo "<div class='card'>
                <b>{$row['full_name']}</b><br>
                {$row['appointment_date']} | {$row['appointment_time']}<br>
                {$row['concern']}<br>
                <span>{$row['status']}</span>
              </div>";
    }
    ?>
</div>

</body>
</html>
<?php
session_start();

// Database connection
$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$database   = "if0_40768160_patient";

$con = new mysqli($servername, $username, $password, $database);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Initialize messages
$success = "";
$error = "";

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_email = $_POST['email']; // Can use $_SESSION['email'] if logged in
    $name          = $_POST['name'];
    $phone         = $_POST['phone'];
    $department    = $_POST['department'];
    $date          = $_POST['date'];
    $time          = $_POST['time'];
    $message       = $_POST['message'];
    $booking_date  = date('Y-m-d'); // current date

    $stmt = $con->prepare("INSERT INTO appointments (patient_email, name, phone, department, date, time, message, booking_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $patient_email, $name, $phone, $department, $date, $time, $message, $booking_date);

    if ($stmt->execute()) {
        $success = "✅ Appointment booked successfully!";
    } else {
        $error = "❌ Failed to book appointment. Please try again.";
    }

    $stmt->close();
}

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Easy Booking - MediSys</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f9f6;
      margin: 0;
      padding: 0;
    }
    header {
      background: #2c7a4b;
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 22px;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2c7a4b;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
      display: block;
      margin: 10px 0 5px;
    }
    input, select, textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }
    button {
      width: 100%;
      padding: 14px;
      background: #2c7a4b;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #25633c;
    }
    .message {
      text-align: center;
      margin-top: 20px;
      font-weight: bold;
    }
    .success {
      color: green;
    }
    .error {
      color: red;
    }
  </style>
</head>
<body>
  <header>MediSys - Appointment Booking</header>

  <div class="container">
    <h2>Book an Appointment</h2>

    <!-- Display PHP messages -->
    <?php if($success) { echo "<div class='message success'>$success</div>"; } ?>
    <?php if($error) { echo "<div class='message error'>$error</div>"; } ?>

    <form method="post" action="">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" required>

      <label for="department">Select Department</label>
      <select id="department" name="department" required>
        <option value="">-- Choose Department --</option>
        <option>General Medicine</option>
        <option>Cardiology</option>
        <option>Dermatology</option>
        <option>Pediatrics</option>
        <option>Orthopedics</option>
      </select>

      <label for="date">Preferred Date</label>
      <input type="date" id="date" name="date" required>

      <label for="time">Preferred Time</label>
      <input type="time" id="time" name="time" required>

      <label for="message">Additional Notes</label>
      <textarea id="message" name="message" rows="3"></textarea>

      <button type="submit">Book Appointment</button>
        <a href="main.html" style="display:block; text-align:center; margin-top:15px; background:#ccc; color:#000; padding:12px; border-radius:8px; text-decoration:none; font-weight:bold;">
    Home
  </a>
    </form>
  </div>
</body>
</html>

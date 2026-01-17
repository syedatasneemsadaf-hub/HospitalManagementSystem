<?php
session_start();

// Ensure patient is logged in
if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}

$patient_email = $_SESSION['email'];

// Database connection
$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$database   = "if0_40768160_patient";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Fetch patient details
$patient_sql = "SELECT * FROM patient WHERE email='$patient_email'";
$patient_res = $con->query($patient_sql);
$patient = $patient_res->fetch_assoc();

// Fetch appointments
$appoint_sql = "SELECT name, phone, department, date, time, message, booking_date 
                FROM appointments 
                WHERE patient_email='$patient_email' 
                ORDER BY date DESC, time DESC";
$appoint_res = $con->query($appoint_sql);

// Fetch reports
$report_sql = "SELECT report_name, report_file, upload_date 
               FROM patient_reports 
               WHERE patient_email='$patient_email' 
               ORDER BY upload_date DESC";
$report_res = $con->query($report_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Dashboard - MediSys</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    .section-title { @apply text-2xl font-bold text-green-700 mb-4; }
    .card { @apply bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transition mb-6; }
    table { @apply w-full border-collapse mb-6; }
    th, td { @apply border px-4 py-2 text-left; }
    th { @apply bg-green-700 text-white; }
</style>
</head>
<body class="bg-gray-50 font-sans">

<!-- Header -->
<header class="bg-green-700 text-white p-4 text-center text-2xl font-bold">
    MediSys - Patient Dashboard
</header>

<div class="max-w-6xl mx-auto p-6">

    <!-- Patient Details -->
    <div class="card">
        <h2 class="section-title">Patient Details</h2>
        <p><strong>Name:</strong> <?= $patient['fname'] ?></p>
        <p><strong>Email:</strong> <?= $patient['email'] ?></p>
        <p><strong>Phone:</strong> <?= $patient['phone'] ?></p>
        <p><strong>Date of Birth:</strong> <?= $patient['dob'] ?></p>
        <p><strong>Gender:</strong> <?= $patient['gender'] ?></p>
    </div>

    <!-- Appointments -->
    <div class="card">
        <h2 class="section-title">Appointments</h2>
        <table>
            <tr>
                <th>Doctor / Department</th>
                <th>Date</th>
                <th>Time</th>
                <th>Notes</th>
                <th>Booking Date</th>
            </tr>
            <?php
            if($appoint_res->num_rows > 0){
                while($row = $appoint_res->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['department']."</td>";
                    echo "<td>".$row['date']."</td>";
                    echo "<td>".$row['time']."</td>";
                    echo "<td>".$row['message']."</td>";
                    echo "<td>".$row['booking_date']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No appointments found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <!-- Reports -->
    <div class="card">
        <h2 class="section-title">Medical Reports</h2>
        <table>
            <tr>
                <th>Report Name</th>
                <th>File</th>
                <th>Upload Date</th>
            </tr>
            <?php
            if($report_res->num_rows > 0){
                while($row = $report_res->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['report_name']."</td>";
                    echo "<td><a href='".$row['report_file']."' target='_blank' class='text-green-700 underline'>View / Download</a></td>";
                    echo "<td>".$row['upload_date']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' class='text-center'>No reports found.</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

/* =======================
   ACCESS CONTROL
======================= */
if (!isset($_SESSION['email']) || $_SESSION['usertype'] !== 'doctor') {
    header("Location: login.html");
    exit();
}

$doctor_email = $_SESSION['email'];

/* =======================
   DATABASE CONNECTION
======================= */
$conn = new mysqli(
    "sql300.infinityfree.com",
    "if0_40768160",
    "Hsptl789",
    "if0_40768160_patient"
);

if ($conn->connect_error) {
    die("Database connection failed");
}

/* =======================
   FETCH REPORTS
======================= */
$doctor_email = $conn->real_escape_string($doctor_email);

$sql = "
    SELECT patient_email, report_name, report_file, upload_date
    FROM patient_reports
    WHERE uploaded_by = '$doctor_email'
    ORDER BY upload_date DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Uploaded Reports</title>
    <style>
        body {
            background: #eef5ff;
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .container {
            background: white;
            max-width: 1100px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #0056b3;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #007bff;
            color: white;
            padding: 12px;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        tr:hover {
            background: #f1f7ff;
        }
        a {
            color: #007bff;
            font-weight: bold;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .empty {
            text-align: center;
            color: gray;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>🩺 Reports Uploaded By Me</h2>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>Patient Email</th>
            <th>Report Name</th>
            <th>Report File</th>
            <th>Uploaded On</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['patient_email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['report_name']) . "</td>";
        echo "<td><a href='" . htmlspecialchars($row['report_file']) . "' target='_blank'>View / Download</a></td>";
        echo "<td>" . date("d M Y h:i A", strtotime($row['upload_date'])) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<div class='empty'>No reports uploaded by you.</div>";
}
?>

</div>

</body>
</html>

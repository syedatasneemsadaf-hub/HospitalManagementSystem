<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

/* =======================
   OPTIONAL ACCESS CONTROL
======================= */
if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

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
   FETCH APPOINTMENTS
======================= */
$sql = "
    SELECT id, name, department, date, time
    FROM appointments
    ORDER BY date ASC, time ASC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <style>
        body {
            background: #eef5ff;
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .container {
            background: white;
            max-width: 900px;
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
        .empty {
            text-align: center;
            color: gray;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>📅 My Appointments</h2>

<?php
if ($result && $result->num_rows > 0) {

    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>Patient Name</th>
            <th>Department</th>
            <th>Date</th>
            <th>Time</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['department']) . "</td>";
        echo "<td>" . date("d M Y", strtotime($row['date'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['time']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "<div class='empty'>No appointments found.</div>";
}
?>

</div>

</body>
</html>

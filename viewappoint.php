<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$patient_email = trim(strtolower($_SESSION['email'])); // normalize email

$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$database   = "if0_40768160_patient";

$con = new mysqli($servername, $username, $password, $database);

if ($con->connect_error) {
    die("Database connection failed");
}

// USE PREPARED STATEMENT (SAFE + ACCURATE)
$sql = "SELECT department, date, time, message 
        FROM appointments 
        WHERE LOWER(patient_email) = ?
        ORDER BY date DESC, time DESC";

$stmt = $con->prepare($sql);
$stmt->bind_param("s", $patient_email);
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Tracking</title>
    <style>
        body { font-family: Arial,sans-serif; background:#f4f9f6; margin:0; padding:0;}
        header { background:#2c7a4b; color:white; padding:15px; text-align:center; font-size:22px; }
        .container { max-width: 800px; margin:40px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
        h2 { text-align:center; color:#2c7a4b; margin-bottom:20px;}
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ccc; padding:12px; text-align:left; }
        th { background:#2c7a4b; color:white; }
        .debug { color:#555; font-size:14px; text-align:center; margin-bottom:10px; }
    </style>
</head>

<body>

<header>MediSys - Appointment Tracking</header>

<div class="container">
    <h2>Your Appointments</h2>

    <!-- DEBUG INFO -->
    <div class="debug">
        Session Email: <?php echo htmlspecialchars($_SESSION['email']); ?><br>
        Appointments Found: <?php echo $res->num_rows; ?>
    </div>

    <table>
        <tr>
            <th>Department</th>
            <th>Date</th>
            <th>Time</th>
            <th>Notes</th>
        </tr>

        <?php
        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['department']}</td>";
                echo "<td>{$row['date']}</td>";
                echo "<td>{$row['time']}</td>";
                echo "<td>{$row['message']}</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr>
                    <td colspan='4' style='text-align:center; color:red;'>
                        No appointments found for this account
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

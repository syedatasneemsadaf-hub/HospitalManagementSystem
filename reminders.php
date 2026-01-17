<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}

$patient_email = $_SESSION['email'];

$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$database   = "if0_40768160_patient";

$con = new mysqli($servername, $username, $password, $database);

$sql = "SELECT department, date, time, message FROM appointments 
        WHERE patient_email='$patient_email' AND date >= CURDATE() 
        ORDER BY date, time";
$res = $con->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reminders</title>
    <style>
        body { font-family: Arial,sans-serif; background:#f4f9f6; margin:0; padding:0;}
        header { background:#2c7a4b; color:white; padding:15px; text-align:center; font-size:22px; }
        .container { max-width: 700px; margin:40px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);}
        h2 { text-align:center; color:#2c7a4b; margin-bottom:20px;}
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ccc; padding:12px; text-align:left; }
        th { background:#2c7a4b; color:white; }
    </style>
</head>
<body>
<header>MediSys - Upcoming Appointments</header>
<div class="container">
    <h2>Your Reminders</h2>
    <table>
        <tr>
            <th>Department</th>
            <th>Date</th>
            <th>Time</th>
            <th>Notes</th>
        </tr>
        <?php
        if($res->num_rows > 0){
            while($row = $res->fetch_assoc()){
                echo "<tr>";
                echo "<td>".$row['department']."</td>";
                echo "<td>".$row['date']."</td>";
                echo "<td>".$row['time']."</td>";
                echo "<td>".$row['message']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4' style='text-align:center;'>No upcoming appointments</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>

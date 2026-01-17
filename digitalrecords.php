<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
    exit();
}

$servername = "sql305.infinityfree.com";
$username   = "if0_39852986";
$password   = "batch3csm";
$database   = "if0_39852986_sadaf";

$con = new mysqli($servername, $username, $password, $database);

$patient_email = $_SESSION['email'];

$sql = "SELECT id, report_name, report_file, upload_date 
        FROM patient_reports 
        WHERE patient_email='$patient_email' 
        ORDER BY upload_date DESC";

$res = $con->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Reports</title>
</head>
<body>
<h2>Your Reports</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Report Name</th>
        <th>View</th>
        <th>Download</th>
        <th>Upload Date</th>
    </tr>
    <?php
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            echo "<tr>";
            echo "<td>".$row['report_name']."</td>";
            // View in browser
            echo "<td><a href='".$row['report_file']."' target='_blank'>View</a></td>";
            // Download directly
            echo "<td><a href='download_report.php?id=".$row['id']."'>Download</a></td>";
            echo "<td>".$row['upload_date']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No reports found.</td></tr>";
    }
    ?>
</table>
</body>
</html>

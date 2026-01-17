<?php
session_start();

/* =======================
   PATIENT ACCESS CONTROL
======================= */
if (!isset($_SESSION['email']) || $_SESSION['usertype'] !== 'patient') {
    header("Location: login.html");
    exit();
}

$patient_email = $_SESSION['email'];

/* =======================
   DATABASE CONNECTION
======================= */
$servername = "sql300.infinityfree.com";
$username   = "if0_40768160";
$password   = "Hsptl789";
$dbname     = "if0_40768160_patient";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed");
}

/* =======================
   FETCH PATIENT REPORTS
======================= */
$stmt = $conn->prepare("
    SELECT report_name, report_file, upload_date 
    FROM patient_reports 
    WHERE patient_email = ?
    ORDER BY upload_date DESC
");
$stmt->bind_param("s", $patient_email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Medical Reports</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 20px;
            max-width: 700px;
            margin: auto;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .no-data {
            text-align: center;
            color: red;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>My Medical Reports</h2>

    <?php if ($result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Report Name</th>
                <th>Uploaded On</th>
                <th>View / Download</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['report_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['upload_date']); ?></td>
                    <td>
                        <a href="<?php echo htmlspecialchars($row['report_file']); ?>" target="_blank">
                            View / Download
                        </a>
                    </td>
                </tr>
            <?php } ?>

        </table>
    <?php } else { ?>
        <p class="no-data">No reports uploaded yet.</p>
    <?php } ?>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
